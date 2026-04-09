@extends('layouts.app')
@section('content')
<div class="row">
  <div class="col-9">
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <strong>{{ $exam->title }}</strong>
        <span id="timer" class="badge bg-danger">Time Left: --:--</span>
      </div>
      <div class="card-body">
        @foreach($questions as $index => $question)
        <div class="mb-4 question-block" data-question-id="{{ $question->id }}">
          <h6>Q{{ $index+1 }}. {{ $question->question_text }}</h6>
          @foreach($question->options as $option)
          <div class="form-check">
            <input class="form-check-input answer-option" type="radio" name="q{{ $question->id }}" value="{{ $option->value }}">
            <label class="form-check-label">{{ $option->label }}. {{ $option->value }}</label>
          </div>
          @endforeach
        </div>
        @endforeach
      </div>
      <div class="card-footer text-end">
        <form method="POST" action="{{ route('student.exam.submit', $exam) }}">@csrf<button class="btn btn-success">Submit Exam</button></form>
      </div>
    </div>
  </div>
  <div class="col-3">
    <div class="card sidebar">
      <div class="card-body">
        <h6>Question Palette</h6>
        <div class="question-palette">
          @foreach($questions as $index => $question)
            <button class="btn btn-outline-secondary btn-sm">{{ $index+1 }}</button>
          @endforeach
        </div>
        <div id="save-status" class="mt-3 text-success">Auto-save enabled</div>
      </div>
    </div>
  </div>
</div>
<script>
const endAt = new Date("{{ $exam->ends_at }}").getTime();
const attemptId = {{ $attempt->id }};
setInterval(() => {
  const diff = endAt - Date.now();
  if (diff <= 0) { document.querySelector('form').submit(); return; }
  const m = Math.floor(diff / 60000); const s = Math.floor((diff % 60000)/1000);
  document.getElementById('timer').innerText = `Time Left: ${m}:${String(s).padStart(2,'0')}`;
}, 1000);

document.querySelectorAll('.answer-option').forEach(el => {
  el.addEventListener('change', () => {
    fetch("{{ route('student.exam.autosave', $exam) }}", {
      method:'POST',
      headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
      body: JSON.stringify({
        attempt_id: attemptId,
        question_id: el.closest('.question-block').dataset.questionId,
        selected_option: el.value,
      })
    }).then(() => document.getElementById('save-status').innerText = 'Saved at ' + new Date().toLocaleTimeString());
  });
});
</script>
@endsection
