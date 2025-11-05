@extends('user.layout.app')

@section('title', 'Chi tiết bài tập')

@section('content')
    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-4 gap-8">

            <!-- Sidebar -->
            <aside class="md:col-span-1 bg-gray-50 rounded-2xl p-6 shadow-sm">
                <h3 class="text-lg font-semibold mb-4">Danh sách bài tập</h3>
                <div class="grid grid-cols-4 md:grid-cols-2 gap-3">
                    @foreach($lesson->exercises as $ex)
                        <a href="{{ route('exercises.show', $ex->id) }}"
                            class="w-12 h-12 flex items-center justify-center rounded-full font-bold
                                         {{ $ex->id == $exercise->id ? 'bg-primary text-white' : ($ex->done ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300') }}">
                            {{ $loop->iteration }}
                        </a>
                    @endforeach
                </div>

                <!-- Progress -->
                @php
                    $done = $lesson->exercises->where('done', true)->count();
                    $total = $lesson->exercises->count();
                    $percent = $total > 0 ? round($done / $total * 100) : 0;
                  @endphp
                <div class="mt-6">
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-primary h-3 rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-2">{{ $percent }}% hoàn thành</p>
                </div>
            </aside>

            <!-- Main content -->
            <div class="md:col-span-3 space-y-8">

                <!-- Quiz -->
                @if($exercise->type === 'quiz')
                    <div class="bg-white rounded-2xl shadow p-6 border">
                        <h3 class="text-lg font-semibold mb-4">Câu hỏi</h3>
                        <p class="mb-6">{{ $exercise->question }}</p>

                        <form id="quizForm">
                            @foreach(json_decode($exercise->options, true) as $i => $ans)
                                <label class="flex items-center px-4 py-3 rounded-lg border cursor-pointer hover:bg-blue-50 mb-2">
                                    <input type="radio" name="answer" value="{{ $i }}" class="mr-3">
                                    <span>{{ $ans }}</span>
                                </label>
                            @endforeach

                            <button type="submit" class="mt-4 px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                                Nộp bài
                            </button>
                        </form>

                        <div id="quizResult" class="hidden mt-4 p-4 rounded-lg border"></div>
                    </div>
                @endif

                <!-- Speaking -->
                @if($exercise->type === 'speaking')
                    <div class="bg-white rounded-2xl shadow p-6 border">
                        <h3 class="text-lg font-semibold mb-6">Luyện phát âm</h3>

                        <p class="text-gray-700 mb-4">Câu mẫu: <strong>{{ $exercise->question }}</strong></p>

                        @if($exercise->audio_sample)
                            <audio controls class="mb-6 w-full">
                                <source src="{{ asset('storage/' . $exercise->audio_sample) }}" type="audio/mpeg">
                                Trình duyệt không hỗ trợ audio.
                            </audio>
                        @endif

                        <div class="flex flex-col items-center space-y-6">
                            <button id="recordBtn"
                                class="transition-all duration-300 w-20 h-20 bg-secondary rounded-full flex items-center justify-center shadow-lg hover:scale-105">
                                <i class="ri-mic-line text-white text-3xl"></i>
                            </button>
                            <canvas id="waveform" class="w-full h-24 bg-gray-100 rounded-lg"></canvas>
                        </div>
                    </div>
                @endif

                <!-- Result -->
                <div id="resultBox" class="hidden bg-gray-50 border rounded-2xl p-6"></div>

            </div>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            /* ================== QUIZ LOGIC ================== */
            const quizForm = document.getElementById("quizForm");
            const quizResult = document.getElementById("quizResult");

            const nextBtn = document.createElement("button");
            nextBtn.textContent = "Bài kế tiếp";
            nextBtn.className = "mt-4 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 hidden";
            quizForm?.after(nextBtn);

            const wrongMessages = [
                "❌ Gần đúng rồi, thử lại nhé!",
                "😅 Hơi sai một chút, xem lại câu hỏi nào!",
                "🤔 Không chính xác, bạn có thể làm tốt hơn!",
                "🙃 Sai nhẹ thôi, cố lên bạn ơi!",
                "❌ Sai rồi, đọc kỹ lại trước khi chọn nhé!"
            ];

            quizForm?.addEventListener("submit", function (e) {
                e.preventDefault();
                const answer = quizForm.querySelector('input[name="answer"]:checked');
                if (!answer) return alert("Vui lòng chọn một đáp án!");

                const userAnswer = answer.value;
                const correctAnswer = "{{ $exercise->answer ?? '' }}";
                const exercises = @json($lesson->exercises->pluck('id'));
                const currentId = {{ $exercise->id }};
                const currentIndex = exercises.indexOf(currentId);
                const isLast = currentIndex === exercises.length - 1;
                const nextId = !isLast ? exercises[currentIndex + 1] : null;

                quizResult.classList.remove("hidden");

                if (userAnswer === correctAnswer) {
                    quizResult.className = "mt-4 p-4 rounded-lg border bg-green-50 border-green-400 text-green-700";
                    quizResult.innerHTML = "✅ Chính xác! Tuyệt vời!";

                    nextBtn.textContent = isLast ? "Tổng kết" : "Bài kế tiếp";
                    nextBtn.classList.remove("hidden");

                    nextBtn.onclick = () => {
                        if (isLast) {
                            quizResult.innerHTML = "<span class='text-blue-600 font-semibold'>🎉 Bạn đã hoàn thành tất cả bài tập!</span>";
                            nextBtn.classList.add("hidden");
                        } else {
                            window.location.href = `/exercises/${nextId}`;
                        }
                    };
                } else {
                    const msg = wrongMessages[Math.floor(Math.random() * wrongMessages.length)];
                    quizResult.className = "mt-4 p-4 rounded-lg border bg-red-50 border-red-400 text-red-700";
                    quizResult.innerHTML = msg;
                    nextBtn.classList.add("hidden");
                }
            });


            /* ================== SPEAKING LOGIC ================== */
            const recordBtn = document.getElementById("recordBtn");
            const resultBox = document.getElementById("resultBox");
            const canvas = document.getElementById("waveform");
            const ctx = canvas?.getContext("2d");

            let mediaRecorder, audioChunks = [];
            let audioContext, analyser, source, dataArray;
            let silenceTimer = null;
            let speakingDetected = false;
            let recording = false;

            recordBtn?.addEventListener("click", async function (e) {
                e.preventDefault();
                if (!recording) startRecording();
                else stopRecording();
            });

            async function startRecording() {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    mediaRecorder = new MediaRecorder(stream);
                    audioChunks = [];

                    audioContext = new AudioContext();
                    analyser = audioContext.createAnalyser();
                    source = audioContext.createMediaStreamSource(stream);
                    source.connect(analyser);
                    analyser.fftSize = 2048;
                    dataArray = new Uint8Array(analyser.fftSize);

                    mediaRecorder.ondataavailable = e => { if (e.data.size > 0) audioChunks.push(e.data); };
                    mediaRecorder.onstop = () => {
                        const blob = new Blob(audioChunks, { type: "audio/wav" });
                        uploadAudio(blob);
                    };

                    mediaRecorder.start();
                    recording = true;
                    toggleMicIcon(true);
                    detectSpeaking();
                    drawWaveform();
                } catch (err) {
                    alert("Không thể truy cập micro: " + err.message);
                }
            }

            function stopRecording() {
                if (recording && mediaRecorder && mediaRecorder.state !== "inactive") {
                    mediaRecorder.stop();
                    toggleMicIcon(false);
                    recording = false;
                    if (audioContext) audioContext.close();
                    clearTimeout(silenceTimer);
                }
            }

            function toggleMicIcon(isRecording) {
                if (isRecording) {
                    recordBtn.classList.add("bg-red-600", "animate-pulse");
                    recordBtn.classList.remove("bg-secondary");
                    recordBtn.innerHTML = '<i class="ri-stop-circle-line text-white text-3xl"></i>';
                } else {
                    recordBtn.classList.remove("bg-red-600", "animate-pulse");
                    recordBtn.classList.add("bg-secondary");
                    recordBtn.innerHTML = '<i class="ri-mic-line text-white text-3xl"></i>';
                }
            }

            function detectSpeaking() {
                analyser.getByteTimeDomainData(dataArray);
                let sum = 0;
                for (let i = 0; i < dataArray.length; i++) {
                    let val = (dataArray[i] - 128) / 128;
                    sum += val * val;
                }
                let rms = Math.sqrt(sum / dataArray.length);

                if (rms > 0.05) {
                    speakingDetected = true;
                    clearTimeout(silenceTimer);
                    silenceTimer = null;
                } else if (speakingDetected && !silenceTimer) {
                    silenceTimer = setTimeout(() => stopRecording(), 2500);
                }

                if (recording) requestAnimationFrame(detectSpeaking);
            }

            function drawWaveform() {
                if (!analyser) return;
                const bufferLength = analyser.fftSize;
                const dataArray = new Uint8Array(bufferLength);
                analyser.getByteTimeDomainData(dataArray);

                ctx.fillStyle = "#f3f4f6";
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.lineWidth = 2;
                ctx.strokeStyle = "#3b82f6";
                ctx.beginPath();

                const sliceWidth = canvas.width / bufferLength;
                let x = 0;
                for (let i = 0; i < bufferLength; i++) {
                    const v = dataArray[i] / 128.0;
                    const y = v * canvas.height / 2;
                    if (i === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                    x += sliceWidth;
                }

                ctx.lineTo(canvas.width, canvas.height / 2);
                ctx.stroke();

                if (recording) requestAnimationFrame(drawWaveform);
            }

            async function uploadAudio(blob) {
                let formData = new FormData();
                formData.append("audio", blob, "record.wav");
                formData.append("mode", "user");
                formData.append("exercise_id", "{{ $exercise->id }}");

                try {
                    let res = await fetch("http://127.0.0.1:5000/upload", {
                        method: "POST",
                        body: formData
                    });
                    let data = await res.json();

                    resultBox.classList.remove("hidden");

                    if (data.ok) {
                        let score = data.result.total_score;
                        let words = data.result.word_diffs || [];

                        // Tô màu từng từ: xanh nếu match, đỏ nếu sai
                        let highlighted = words.map(w => {
                            // hiển thị từ người đọc, nếu không có thì fallback sang từ mẫu
                            let display = w.user && w.user.trim() !== "" ? w.user : (w.expected || "");
                            return `<span style="color:${w.match ? '#16a34a' : '#dc2626'}; font-weight:${w.match ? '600' : '500'}">${display}</span>`;
                        }).join(" ");

                        resultBox.innerHTML = `
                    <div class="space-y-3">
                      <p>Kết quả: ${highlighted}</p>
                      <p class="mt-3 font-semibold ${score >= 0.6 ? 'text-green-700' : 'text-red-600'}">
                        ${score >= 0.6 ? '✅ Phát âm tốt!' : '❌ Cần luyện thêm!'} (${Math.round(score * 100)}%)
                      </p>
                    </div>
                `;
                    } else {
                        resultBox.innerHTML = `<p class="text-red-600">Lỗi: ${data.error}</p>`;
                    }

                } catch (err) {
                    alert("Không thể kết nối Flask API: " + err.message);
                }
            }

        });
    </script>
@endsection
