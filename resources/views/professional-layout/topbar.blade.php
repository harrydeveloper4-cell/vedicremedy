<div class="content-top flex justify-between items-center">
    <!-- Sidebar Toggle Button -->
    <div class="side-head flex items-center">
       <a href="#" id="sidebarToggle">
          <svg class="w-6 h-6  transition-transform duration-300" id="sidebarIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7" />
          </svg>
       </a>
       <span class="ml-2" id="nav-title">Dashboard</span>

    </div>
 
    <!-- Dark/Light Mode Toggle -->
    <div class="nightmode">
       <a href="#" id="themeToggle">
          <svg class="w-6 h-6" id="themeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m7.071-7.071h1M3.929 12h1m13.657 6.364l-.707-.707M6.364 6.364l-.707-.707m12 0l-.707.707M6.364 17.657l-.707.707M12 5a7 7 0 100 14a7 7 0 000-14z" />
          </svg>
       </a>
    </div>
 </div>
 <script>
    // Sidebar Toggle
    document.getElementById("sidebarToggle").addEventListener("click", function () {
       let sidebarIcon = document.getElementById("sidebarIcon");
       sidebarIcon.classList.toggle("rotate-180"); // Rotate icon when toggled
    });
 
    // Theme Toggle
    document.getElementById("themeToggle").addEventListener("click", function () {
       let html = document.documentElement;
       let themeIcon = document.getElementById("themeIcon");
 
       if (html.classList.contains("dark")) {
          html.classList.remove("dark");
          themeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m7.071-7.071h1M3.929 12h1m13.657 6.364l-.707-.707M6.364 6.364l-.707-.707m12 0l-.707.707M6.364 17.657l-.707.707M12 5a7 7 0 100 14a7 7 0 000-14z" />`; // Sun Icon
       } else {
          html.classList.add("dark");
          themeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.293 14.293A8 8 0 119.707 6.707a8 8 0 017.586 7.586z" />`; // Moon Icon
       }
    });
 </script>

 <script>
    document.getElementById("sidebarToggle").addEventListener("click", function () {
    document.querySelector(".dashboard").classList.toggle("small"); // Toggle class
});

 </script>

<script>
   // Laravel se current route name get kar rahe hain
   let currentRoute = "{{ Route::currentRouteName() }}";

   // Title ko set karo dynamically
   document.getElementById("nav-title").textContent = currentRoute
       .replace("admin.", "") // "admin." hatao
       .replace(/\./g, " ") // Dots ko space se replace karo
       .replace(/-/g, " ") // Dashes ko bhi space me convert karo
       .replace(/\b\w/g, char => char.toUpperCase()); // Pehla letter capital
</script>

 