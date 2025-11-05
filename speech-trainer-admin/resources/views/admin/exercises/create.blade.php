@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Thêm bài tập</h1>
<form method="POST" action="{{ route('admin.exercises.store') }}" enctype="multipart/form-data" class="space-y-4">
  @csrf

  <label>Khóa học</label>
  <select name="course_id" id="course_id" class="border w-full p-2">
    <option value="">-- Chọn khóa học --</option>
    @foreach($courses as $course)
      <option value="{{ $course->id }}">{{ $course->title }}</option>
    @endforeach
  </select>

  <label>Bài học</label>
  <select name="lesson_id" id="lesson_id" class="border w-full p-2">
    <option value="">-- Chọn bài học --</option>
  </select>

  <label>Loại bài tập</label>
  <select name="type" id="type" class="border w-full p-2">
    <option value="speaking" selected>Speaking</option>
    <option value="quiz">Quiz</option>
    <option value="theory_check">Theory Check</option>
  </select>

  <label>Câu hỏi / Câu mẫu</label>
  <textarea name="question" class="border w-full p-2"></textarea>

  {{-- Quiz answers --}}
  <div id="quiz-fields" class="hidden">
    <label>Đáp án</label>
    @for($i=1;$i<=4;$i++)
      <div class="flex items-center mb-2">
        <input type="radio" name="answer" value="{{ $i }}" class="mr-2">
        <input type="text" name="options[{{ $i }}]" class="border w-full p-2" placeholder="Đáp án {{ $i }}">
      </div>
    @endfor
  </div>

  {{-- Speaking audio --}}
  <div id="speaking-fields">
    <label>Upload file MP3 mẫu</label>
    <input type="file" name="audio_sample" accept="audio/mp3" class="border w-full p-2">
  </div>

  <label>Bài tập miễn phí?</label>
  <select name="is_free" class="border w-full p-2">
    <option value="1">Miễn phí</option>
    <option value="0">Mở khóa (trả phí)</option>
  </select>

  <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Lưu</button>
</form>

<script>
function toggleFields(type){
  document.getElementById('quiz-fields').style.display = type === 'quiz' ? 'block' : 'none';
  document.getElementById('speaking-fields').style.display = type === 'speaking' ? 'block' : 'none';
}
toggleFields('speaking');

document.getElementById('type').addEventListener('change', function(){
  toggleFields(this.value);
});

// load lessons theo course
document.getElementById('course_id').addEventListener('change', function(){
  let courseId = this.value;
  let lessonSelect = document.getElementById('lesson_id');
  lessonSelect.innerHTML = '<option value="">-- Chọn bài học --</option>';

  if(courseId){
    fetch(`/admin/courses/${courseId}/lessons-json`)
      .then(res => res.json())
      .then(data => {
        data.forEach(lesson => {
          let opt = document.createElement('option');
          opt.value = lesson.id;
          opt.textContent = lesson.title;
          lessonSelect.appendChild(opt);
        });
      });
  }
});
</script>
@endsection
