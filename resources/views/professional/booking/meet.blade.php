@include('professional-layout.header')
@include('professional-layout.topbar')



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

            <div class="text-center mt-3">
                <button id="startRecording" class="theme-btn1">Start Recording</button>
<button id="stopRecording" class="theme-btn2" style="display:none;">Stop Recording</button>

            </div>
            
        </div>
    </div>
  </div>  
</section>

@include('professional-layout.footer')


<script>
let mediaRecorder;
let recordedChunks = [];

document.getElementById('startRecording').addEventListener('click', async () => {
    try {
        const stream = await navigator.mediaDevices.getDisplayMedia({ video: true, audio: true });
        mediaRecorder = new MediaRecorder(stream);
        recordedChunks = [];

        mediaRecorder.ondataavailable = event => {
            if (event.data.size > 0) recordedChunks.push(event.data);
        };

        mediaRecorder.onstop = async () => {
            const blob = new Blob(recordedChunks, { type: 'video/webm' });
            const formData = new FormData();
            formData.append('video', blob, 'meeting_recording.webm');

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const response = await fetch('{{ route("user.booking.upload") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                        // Don't set Content-Type manually with FormData
                    },
                    body: formData
                });

                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    const result = await response.json();
                    console.log('Server JSON response:', result);
                    if (response.ok) {
                        alert('Recording uploaded!');
                    } else {
                        alert('Upload failed: ' + result.message);
                    }
                } else {
                    const errorText = await response.text();
                    console.log('Unexpected response (non-JSON):', errorText);
                    alert('Upload failed. Server returned unexpected response.');
                }
            } catch (error) {
                console.log('Upload error:', error);
                alert('Upload failed.');
            }
        };

        mediaRecorder.start();
        document.getElementById('stopRecording').style.display = 'inline-block';
    } catch (err) {
        console.error('Error accessing screen:', err);
        alert('Could not start screen recording.');
    }
});

document.getElementById('stopRecording').addEventListener('click', () => {
    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        mediaRecorder.stop();
        document.getElementById('stopRecording').style.display = 'none';
    }
});
</script>


