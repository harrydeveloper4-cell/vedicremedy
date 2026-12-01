@include('user-layout.header')
@include('user-layout.topbar')

<!-- Meeting Section -->
<section class="contact-sec profile">
    <div class="container">
          <div class="btm-logo">
                 <img src="{{asset('images/logo.png')}}" alt=""> 
            </div>
      <h2 class="grd-title">Live Meeting</h2>
      <div class="row justify-content-center mt-4">
          <div class="col-md-10">
              <iframe
                  src="{{ $meetingLink }}"
                  allow="camera; microphone; fullscreen; display-capture"
                  style="width: 100%; height: 800px; border: none;"
                  allowfullscreen>
              </iframe>
  
             
  
          </div>
      </div>
       
    </div>  
  </section>
  


@include('user-layout.footer')


<script>
    let mediaRecorder;
    let recordedChunks = [];

    document.getElementById('startRecording').addEventListener('click', async () => {
        const stream = await navigator.mediaDevices.getDisplayMedia({
            video: true,
            audio: true
        });

        mediaRecorder = new MediaRecorder(stream);
        recordedChunks = [];

        mediaRecorder.ondataavailable = function (event) {
            if (event.data.size > 0) {
                recordedChunks.push(event.data);
            }
        };

        mediaRecorder.onstop = async function () {
            const blob = new Blob(recordedChunks, { type: 'video/webm' });
            const formData = new FormData();
            formData.append('video', blob, 'meeting_recording.webm');

            try {
                await fetch('{{ route("user.booking.upload") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });
                alert('Recording uploaded!');
            } catch (error) {
                alert('Upload failed.');
            }
        };

        mediaRecorder.start();

        setTimeout(() => {
            mediaRecorder.stop();
        }, 15 * 60 * 1000); // 15 min
    });
</script>


