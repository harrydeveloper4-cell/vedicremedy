@include('include.head')
@include('include.header')
    

<section class="selection-room prod-detail">
  <div class="container">
    <div class="row">

      <div class="col-md-3">
        <div class="ctgry-sec">
          <a href="{{ route('tantriks') }}">
            <span><img src="{{ asset('images/banner-icon3.png') }}" alt=""></span>
          </a>
        </div>
      </div>

      <div class="col-md-9">
        <div class="connect-btn">
          <h3 class="grd-title">Tantrik 01</h3>
          <h4>Specialize in a palm reading ...</h4>
          <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed</p>
          
          <h4>Days Available</h4>
          <div class="day-selector">
            <input type="radio" id="monday" name="day" value="M">
            <label for="monday">M</label>

            <input type="radio" id="tuesday" name="day" value="T">
            <label for="tuesday">T</label>

            <input type="radio" id="wednesday" name="day" value="W">
            <label for="wednesday">W</label>

            <input type="radio" id="thursday" name="day" value="Th">
            <label for="thursday">Th</label>

            <input type="radio" id="friday" name="day" value="F">
            <label for="friday">F</label>

            <input type="radio" id="saturday" name="day" value="S">
            <label for="saturday">S</label>

            <input type="radio" id="sunday" name="day" value="Su">
            <label for="sunday">S</label>
          </div>

          <h4>45-Minute Meeting</h4>
          <p>Choose a Time Slot</p>
          <div class="select-wrapper">
            <select id="timeSlots"></select>
          </div>

          <div class="create-account text-center aos-init aos-animate" data-aos="zoom-in" data-aos-duration="1000">
            <a class="theme-btn1" href="{{ route('cart') }}">Book Now</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



@include('include.links')
<script>
  // Initialize AOS
  AOS.init({
    duration: 2000, // Optional global override
    once: true, // Animates only once on scroll
  });
</script>

<script>
        function generateTimeSlots() {
            let startTime = 1 * 60; // 1:00 AM in minutes
            let endTime = 24 * 60; // 12:00 AM (next day) in minutes
            let interval = 45; // 45 minutes
            let select = document.getElementById("timeSlots");

            while (startTime < endTime) {
                let hours = Math.floor(startTime / 60);
                let minutes = startTime % 60;
                let endMinutes = (startTime + interval) % 60;
                let endHours = Math.floor((startTime + interval) / 60);

                let startLabel = formatTime(hours, minutes);
                let endLabel = formatTime(endHours, endMinutes);

                let option = document.createElement("option");
                option.value = startLabel;
                option.textContent = `${startLabel} - ${endLabel}`;
                select.appendChild(option);

                startTime += interval;
            }
        }

        function formatTime(hours, minutes) {
            let period = hours >= 12 ? "PM" : "AM";
            hours = hours % 12 || 12; // Convert 24-hour to 12-hour format
            let minFormatted = minutes.toString().padStart(2, "0");
            return `${hours}:${minFormatted} ${period}`;
        }

        generateTimeSlots();
    </script>