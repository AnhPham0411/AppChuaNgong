import os
import json
import uuid
import unicodedata
import re
import difflib
from datetime import datetime, UTC
from flask import Flask, request, jsonify
from flask_cors import CORS
from phonemizer import phonemize
import librosa
import whisper

# ======================
# ⚙️ CONFIG
# ======================
app = Flask(__name__)
CORS(app)

BASE_DIR = os.path.abspath(os.path.dirname(__file__))
UPLOAD_DIR = os.path.join(BASE_DIR, "uploads")
DATA_DIR = os.path.join(BASE_DIR, "data")
TEMPLATE_DIR = os.path.join(DATA_DIR, "templates")

os.makedirs(UPLOAD_DIR, exist_ok=True)
os.makedirs(DATA_DIR, exist_ok=True)
os.makedirs(TEMPLATE_DIR, exist_ok=True)

# load whisper model once
model = whisper.load_model("base")

# ======================
# 🧩 HELPERS
# ======================

def text_to_phonemes(text, lang="vi"):
    """Chuyển text -> list phoneme rời, bỏ dấu, bỏ khoảng trắng/ký tự thừa."""
    os.environ["PHONEMIZER_ESPEAK_PATH"] = r"C:\Program Files\eSpeak NG\espeak-ng.exe"
    try:
        ph = phonemize(
            text,
            language=lang,
            backend="espeak",
            strip=True,
            njobs=1,
            separator=" "
        )
        # lọc bỏ khoảng trắng, xuống dòng, ký tự rỗng
        phonemes = [p for p in ph.split() if p.strip()]
        # chuẩn hóa: bỏ dấu, về chữ thường
        phonemes = [strip_tone(p.lower()) for p in phonemes]
        return phonemes
    except Exception as e:
        print("Phonemizer error:", e)
        return [c for c in strip_tone(text.lower()) if c.strip()]

def transcribe_audio(path):
    """Dùng whisper để nhận diện text từ audio path"""
    if os.path.getsize(path) < 2000:
        raise ValueError("File audio quá nhỏ hoặc rỗng.")
    result = model.transcribe(path, language="vi")
    text = result.get("text", "").strip()
    if not text:
        raise ValueError("Không nhận diện được nội dung từ audio.")
    return text

def save_audio(file_storage, subfolder):
    """Lưu file upload vào uploads/{subfolder}/ và trả về path tuyệt đối"""
    ext = os.path.splitext(file_storage.filename)[1].lower() or ".wav"
    filename = f"{datetime.now(UTC).strftime('%Y%m%d_%H%M%S')}_{uuid.uuid4().hex}{ext}"
    folder_path = os.path.join(UPLOAD_DIR, subfolder)
    os.makedirs(folder_path, exist_ok=True)
    path = os.path.join(folder_path, filename)
    file_storage.save(path)
    return path

def audio_features(path):
    """Tính duration & RMS trung bình, trả dict."""
    y, sr = librosa.load(path, sr=None, mono=True)
    duration = librosa.get_duration(y=y, sr=sr)
    rms = librosa.feature.rms(y=y)[0]
    return {"duration": float(duration), "avg_rms": float(rms.mean()), "max_rms": float(rms.max())}

def strip_tone(text):
    """Bỏ dấu (unicode decomposition)."""
    return ''.join(c for c in unicodedata.normalize('NFD', text) if unicodedata.category(c) != 'Mn')

def clean_phoneme(ph):
    if not ph:
        return ""
    ph = re.sub(r'[^\w]', '', ph)
    return strip_tone(ph.lower())

def align_phonemes(admin_ph, user_ph):
    """
    So khớp danh sách phoneme (admin_ph, user_ph).
    Trả về (accuracy, details) với details là list các dict:
      { expected, user, match }
    """
    admin_clean = [clean_phoneme(p) for p in admin_ph if clean_phoneme(p)]
    user_clean = [clean_phoneme(p) for p in user_ph if clean_phoneme(p)]

    matcher = difflib.SequenceMatcher(None, admin_clean, user_clean)
    details = []
    matches = 0
    for tag, i1, i2, j1, j2 in matcher.get_opcodes():
        if tag == 'equal':
            for k in range(i2 - i1):
                a_idx = i1 + k
                u_idx = j1 + k
                details.append({
                    "expected": admin_ph[a_idx] if a_idx < len(admin_ph) else None,
                    "user": user_ph[u_idx] if u_idx < len(user_ph) else None,
                    "match": True
                })
                matches += 1
        else:
            max_len = max(i2 - i1, j2 - j1)
            for k in range(max_len):
                a_idx = i1 + k
                u_idx = j1 + k
                details.append({
                    "expected": admin_ph[a_idx] if a_idx < len(admin_ph) else None,
                    "user": user_ph[u_idx] if u_idx < len(user_ph) else None,
                    "match": False
                })
    accuracy = matches / len(admin_clean) if admin_clean else 0.0
    return accuracy, details

def normalize_word(w: str) -> str:
    if not w:
        return ""
    # về chữ thường, bỏ khoảng trắng đầu cuối
    w = w.lower().strip()
    # bỏ dấu tiếng Việt
    w = ''.join(c for c in unicodedata.normalize('NFD', w) if unicodedata.category(c) != 'Mn')
    # bỏ dấu câu, ký tự không phải chữ/số
    w = re.sub(r'[^\w]', '', w)
    return w

def evaluate_duration_intensity(admin_feats, user_feats):
    duration_ratio = user_feats["duration"] / admin_feats["duration"] if admin_feats["duration"] > 0 else 0
    rms_ratio = user_feats["avg_rms"] / admin_feats["avg_rms"] if admin_feats["avg_rms"] > 0 else 0
    dur_score = 1.0 - abs(1.0 - min(max(duration_ratio, 0), 2.0))
    rms_score = 1.0 - abs(1.0 - min(max(rms_ratio, 0), 2.0))
    score = 0.5 * dur_score + 0.5 * rms_score
    return max(0.0, min(score, 1.0))

def weighted_total_score(ph_acc, cons_score, durint_score, weights=(0.5,0.25,0.25)):
    w1,w2,w3 = weights
    return round(w1*ph_acc + w2*cons_score + w3*durint_score, 3)

# ======================
# 🎤 ROUTES
# ======================

@app.route('/upload', methods=['POST'])
def upload_audio():
    """
    mode=admin -> lưu template: must provide exercise_id, admin_text, audio file
    mode=user  -> so sánh user audio với template stored at templates/{exercise_id}.json
    """
    mode = request.form.get("mode")
    exercise_id = request.form.get("exercise_id")

    # Nếu thiếu exercise_id: admin có thể cho phép tạo id tự động, user thì lỗi
    if not exercise_id:
        if mode == "admin":
            exercise_id = datetime.now(UTC).strftime("%Y%m%d%H%M%S")
        else:
            return jsonify({"ok": False, "error": "Thiếu exercise_id"}), 400

    template_path = os.path.join(TEMPLATE_DIR, f"{exercise_id}.json")

    # ------------------ ADMIN UPLOAD ------------------
    if mode == "admin":
        admin_text = request.form.get("admin_text", "").strip()
        admin_audio = request.files.get("audio")
        if not admin_text or not admin_audio:
            return jsonify({"ok": False, "error": "Thiếu text hoặc audio."}), 400

        saved_path = save_audio(admin_audio, f"admin/{exercise_id}")
        phonemes = text_to_phonemes(admin_text)
        feats = audio_features(saved_path)

        template = {
            "exercise_id": exercise_id,
            "text": admin_text,
            "phonemes": phonemes,
            "audio_path": saved_path,
            "features": feats,
            "saved_at": datetime.now(UTC).isoformat()
        }

        with open(template_path, "w", encoding="utf-8") as f:
            json.dump(template, f, ensure_ascii=False, indent=2)

        return jsonify({"ok": True, "message": "Đã lưu mẫu admin.", "exercise_id": exercise_id})

    # ------------------ USER UPLOAD / EVALUATE ------------------
    elif mode == "user":
        user_audio = request.files.get("audio")
        if not user_audio:
            return jsonify({"ok": False, "error": "Thiếu audio người dùng."}), 400

        if not os.path.exists(template_path):
            return jsonify({"ok": False, "error": f"Chưa có mẫu admin cho bài {exercise_id}."}), 400

        # load template
        with open(template_path, "r", encoding="utf-8") as f:
            admin_template = json.load(f)

        user_path = save_audio(user_audio, f"user/{exercise_id}")

        # transcribe user audio
        try:
            user_text = transcribe_audio(user_path)
        except Exception as e:
            return jsonify({"ok": False, "error": f"Lỗi nhận diện: {str(e)}"}), 400

        # phoneme-level
        admin_ph = admin_template.get("phonemes", [])
        user_ph = text_to_phonemes(user_text)

        admin_feats = admin_template.get("features", {"duration": 1.0, "avg_rms": 1.0})
        user_feats = audio_features(user_path)

        ph_acc, phoneme_details = align_phonemes(admin_ph, user_ph)
        durint_score = evaluate_duration_intensity(admin_feats, user_feats)
        total = weighted_total_score(ph_acc, 1.0, durint_score)
        label = "✅ Tốt lắm, chuyển bài!" if total >= 0.6 else "⚠️ Chưa đạt, thử lại nhé!"

        # ------------------ word-level alignment for highlighting ------------------
        admin_text = admin_template.get("text", "")
        admin_words = [w for w in re.split(r'\s+', admin_text.strip()) if w]
        user_words = [w for w in re.split(r'\s+', user_text.strip()) if w]

        # use SequenceMatcher on words
        matcher = difflib.SequenceMatcher(None, [w.lower() for w in admin_words], [w.lower() for w in user_words])
        word_diffs = []
        for tag, i1, i2, j1, j2 in matcher.get_opcodes():
            if tag == 'equal':
                for k in range(i2 - i1):
                    aw = admin_words[i1 + k]
                    uw = user_words[j1 + k]
                    word_diffs.append({"expected": aw, "user": uw, "match": True})
            else:
                max_len = max(i2 - i1, j2 - j1)
                for k in range(max_len):
                    aw = admin_words[i1 + k] if i1 + k < i2 else ""
                    uw = user_words[j1 + k] if j1 + k < j2 else ""
                    # treat empty expected as extra user word (mark false)
                    match = (normalize_word(aw) == normalize_word(uw)) and aw != ""
                    word_diffs.append({
                        "expected": aw,   # vẫn giữ nguyên để hiển thị có dấu
                        "user": uw,       # vẫn giữ nguyên để hiển thị
                        "match": match
                    })

        response_payload = {
            "ok": True,
            "result": {
                "exercise_id": exercise_id,
                "recognized_text": user_text,
                "phoneme_accuracy": ph_acc,
                "duration_intensity_score": durint_score,
                "total_score": total,
                "label": label,
                "phoneme_details": phoneme_details,  # phoneme-level list
                "word_diffs": word_diffs               # word-level for highlighting
            }
        }
        return jsonify(response_payload)

    else:
        return jsonify({"ok": False, "error": "Thiếu tham số mode (admin/user)."}), 400


# ======================
# 🚀 RUN
# ======================
if __name__ == "__main__":
    print("Flask server running at http://127.0.0.1:5000")
    app.run(host="0.0.0.0", port=5000, debug=True)
