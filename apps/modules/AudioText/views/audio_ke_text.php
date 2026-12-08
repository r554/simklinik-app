<section class="content-header">
  <h1><i class="fa fa-microphone"></i> Audio ke Text <small>Konversi suara menjadi tulisan</small></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo site_url('dashboard'); ?>" class="ajaxify"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Audio ke Text</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-9 col-md-offset-1">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title"><i class="fa fa-comments"></i> Hasil Transkripsi</h3>
        </div>
        <div class="box-body">
          <div class="form-group">
            <label for="audio-text-result">Teks hasil suara</label>
            <textarea id="audio-text-result" class="form-control" rows="10" placeholder="Klik tombol mikrofon, lalu mulai berbicara..."></textarea>
          </div>
          <div class="form-inline">
            <div class="form-group">
              <label for="audio-text-language" class="sr-only">Bahasa</label>
              <select id="audio-text-language" class="form-control">
                <option value="id-ID">Bahasa Indonesia</option>
                <option value="en-US">English</option>
                <option value="ms-MY">Bahasa Melayu</option>
              </select>
            </div>
            <button type="button" class="btn btn-primary" id="audio-text-microphone">
              <i class="fa fa-microphone"></i> Mulai Merekam
            </button>
            <button type="button" class="btn btn-default" id="audio-text-copy">
              <i class="fa fa-copy"></i> Salin
            </button>
            <button type="button" class="btn btn-default" id="audio-text-clear">
              <i class="fa fa-trash"></i> Hapus
            </button>
          </div>
          <p id="audio-text-status" class="help-block" aria-live="polite" style="margin-bottom:0;margin-top:12px;">Siap digunakan.</p>
        </div>
      </div>
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i>
        Izinkan akses mikrofon ketika diminta browser. Fitur ini membutuhkan Chrome atau Edge dan koneksi HTTPS/localhost.
      </div>
    </div>
  </div>
</section>

<script type="text/javascript">
(function () {
    var Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    var input = document.getElementById('audio-text-result');
    var button = document.getElementById('audio-text-microphone');
    var language = document.getElementById('audio-text-language');
    var status = document.getElementById('audio-text-status');
    var copyButton = document.getElementById('audio-text-copy');
    var clearButton = document.getElementById('audio-text-clear');

    if (!input || !button || !language || !status) return;

    if (!Recognition) {
        button.disabled = true;
        status.textContent = 'Browser ini belum mendukung voice-to-text. Gunakan Chrome atau Edge.';
        return;
    }

    var recognition = new Recognition();
    recognition.continuous = true;
    recognition.interimResults = true;

    var isRecording = false;
    var restartTimer = null;
    var baseText = '';
    var finalText = '';

    function normalize(text) {
        return text.replace(/\s+/g, ' ').trim();
    }

    function render(interim) {
        var parts = [baseText, normalize(finalText), normalize(interim || '')];
        input.value = parts.filter(function (part) { return part !== ''; }).join(' ');
    }

    function setButtonRecording(state) {
        if (state) {
            button.className = 'btn btn-danger';
            button.innerHTML = '<i class="fa fa-stop"></i> Berhenti Merekam';
        } else {
            button.className = 'btn btn-primary';
            button.innerHTML = '<i class="fa fa-microphone"></i> Mulai Merekam';
        }
    }

    function startRecognition() {
        recognition.lang = language.value;
        try {
            recognition.start();
        } catch (error) {
            // start() throws when a session is already active; ignore and keep waiting.
        }
    }

    button.addEventListener('click', function () {
        if (isRecording) {
            isRecording = false;
            clearTimeout(restartTimer);
            setButtonRecording(false);
            recognition.stop();
            status.textContent = 'Perekaman dihentikan.';
            return;
        }

        baseText = normalize(input.value);
        finalText = '';
        isRecording = true;
        setButtonRecording(true);
        status.textContent = 'Mendengarkan... Silakan berbicara.';
        startRecognition();
    });

    recognition.addEventListener('start', function () {
        status.textContent = 'Mendengarkan... Silakan berbicara.';
    });

    recognition.addEventListener('result', function (event) {
        var interim = '';
        for (var index = event.resultIndex; index < event.results.length; index++) {
            var transcript = event.results[index][0].transcript;
            if (event.results[index].isFinal) {
                finalText += ' ' + transcript;
            } else {
                interim += transcript;
            }
        }
        render(interim);
    });

    recognition.addEventListener('error', function (event) {
        if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
            isRecording = false;
            clearTimeout(restartTimer);
            setButtonRecording(false);
            status.textContent = 'Izin mikrofon ditolak oleh browser.';
            return;
        }

        // 'no-speech' and 'aborted' are recoverable; keep the session alive.
        if (isRecording && event.error !== 'aborted') {
            status.textContent = 'Menunggu suara...';
        }
    });

    recognition.addEventListener('end', function () {
        if (isRecording) {
            // Chrome closes the session after a silence gap; restart to keep recording until Stop.
            clearTimeout(restartTimer);
            restartTimer = setTimeout(startRecognition, 250);
        } else {
            setButtonRecording(false);
        }
    });

    copyButton.addEventListener('click', function () {
        if (!input.value) return;
        navigator.clipboard.writeText(input.value).then(function () {
            status.textContent = 'Teks berhasil disalin.';
        });
    });

    clearButton.addEventListener('click', function () {
        input.value = '';
        baseText = '';
        finalText = '';
        status.textContent = 'Teks dihapus.';
    });

    language.addEventListener('change', function () {
        if (isRecording) {
            clearTimeout(restartTimer);
            recognition.stop();
            restartTimer = setTimeout(startRecognition, 250);
        }
    });
}());
</script>
