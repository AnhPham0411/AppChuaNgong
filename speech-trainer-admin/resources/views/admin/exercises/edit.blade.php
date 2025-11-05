@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Sửa bài tập</h1>
<form method="POST" action="{{ route('admin.exercises.update',$exercise) }}" enctype="multipart/form-data" class="space-y-4">
  @csrf @method('PUT')

  <label>Khóa học</label>
  <select name="course_id" id="course_id" class="border w-full p-2">
    <option value="">-- Chọn khóa học --</option>
    @foreach($courses as $course)
      <option value="{{ $course->id }}" @if($exercise->lesson->course_id==$course->id) selected @endif>
        {{ $course->title }}
      </option>
    @endforeach
  </select>

  <label>Bài học</label>
  <select name="lesson_id" id="lesson_id" class="border w-full p-2">
    <option value="">-- Chọn bài học --</option>
    @foreach($exercise->lesson->course->lessons as $lesson)
      <option value="{{ $lesson->id }}" @if($exercise->lesson_id==$lesson->id) selected @endif>
        {{ $lesson->title }}
      </option>
    @endforeach
  </select>

  <label>Loại bài tập</label>
  <select name="type" id="type" class="border w-full p-2">
    <option value="speaking" @if($exercise->type=='speaking') selected @endif>Speaking</option>
    <option value="quiz" @if($exercise->type=='quiz') selected @endif>Quiz</option>
    <option value="theory_check" @if($exercise->type=='theory_check') selected @endif>Theory Check</option>
  </select>

  <label>Câu hỏi</label>
  <textarea name="question" class="border w-full p-2">{{ $exercise->question }}</textarea>

  {{-- Quiz answers --}}
  <div id="quiz-fields" class="{{ $exercise->type=='quiz' ? '' : 'hidden' }}">
    <label>Đáp án</label>
    @for($i=1;$i<=4;$i++)
      <div class="flex items-center mb-2">
        <input type="radio" name="correct_answer" value="{{ $i }}"
          {{ $exercise->correct_answer==$i ? 'checked' : '' }} class="mr-2">
        <input type="text" name="answers[{{ $i }}]" class="border w-full p-2"
          value="{{ $exercise->answers[$i] ?? '' }}" placeholder="Đáp án {{ $i }}">
      </div>
    @endfor
  </div>

  {{-- Speaking audio --}}
  <div id="speaking-fields" class="{{ $exercise->type=='speaking' ? '' : 'hidden' }}">
    <label>Upload file MP3</label>
    <input type="file" name="audio" accept="audio/mp3" class="border w-full p-2">
    @if($exercise->audio)
      <p class="mt-2">File hiện tại:
        <a href="{{ asset('storage/'.$exercise->audio) }}" target="_blank">Nghe</a>
      </p>
    @endif
  </div>

  <label>Bài tập miễn phí?</label>
  <select name="is_free" class="border w-full p-2">
    <option value="1" @if($exercise->is_free) selected @endif>Miễn phí</option>
    <option value="0" @if(!$exercise->is_free) selected @endif>Mở khóa (trả phí)</option>
  </select>

  <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cập nhật</button>
</form>

<script>
document.getElementById('type').addEventListener('change', function(){
  document.getElementById('quiz-fields').style.display = this.value === 'quiz' ? 'block' : 'none';
  document.getElementById('speaking-fields').style.display = this.value === 'speaking' ? 'block' : 'none';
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
