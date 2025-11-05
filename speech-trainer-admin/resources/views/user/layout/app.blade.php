<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VietVoice - Luyện phát âm tiếng Việt</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: { primary: "#1976D2", secondary: "#FF9800" },
            borderRadius: {
              none: "0px",
              sm: "4px",
              DEFAULT: "8px",
              md: "12px",
              lg: "16px",
              xl: "20px",
              "2xl": "24px",
              "3xl": "32px",
              full: "9999px",
              button: "8px",
            },
          },
        },
      };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" type="image/png" href="{{ asset('storage/logo/logo.png') }}">

    <link
      href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css"
      rel="stylesheet"
    />
    <style>
      :where([class^="ri-"])::before {
        content: "\f3c2";
      }
      body {
        font-family: "Nunito", sans-serif;
      }
      .gradient-bg {
        background: linear-gradient(135deg, #e3f2fd 0%, #ffffff 100%);
      }
      .pulse-animation {
        animation: pulse 2s infinite;
      }
      @keyframes pulse {
        0%,
        100% {
          transform: scale(1);
        }
        50% {
          transform: scale(1.05);
        }
      }
      .waveform {
        background: linear-gradient(
          90deg,
          #1976d2 0%,
          #42a5f5 50%,
          #1976d2 100%
        );
        height: 4px;
        border-radius: 2px;
        animation: waveMove 1.5s ease-in-out infinite;
      }
      @keyframes waveMove {
        0%,
        100% {
          transform: scaleX(1);
        }
        50% {
          transform: scaleX(1.2);
        }
      }
      .streak-fire {
        color: #ff5722;
        animation: flicker 1s ease-in-out infinite alternate;
      }
      @keyframes flicker {
        0% {
          opacity: 1;
        }
        100% {
          opacity: 0.8;
        }
      }
    </style>
  </head>
  <body class="bg-gray-50"></body>
@include('user.layout.header')

<main>
  @yield('content')
</main>

@include('user.layout.footer')
<script id="mobile-menu">
      document.addEventListener("DOMContentLoaded", function () {
        const mobileMenuButton = document.createElement("button");
        mobileMenuButton.className =
          "md:hidden w-8 h-8 flex items-center justify-center";
        mobileMenuButton.innerHTML = '<i class="ri-menu-line text-xl"></i>';
        const headerRight = document.querySelector(
          "header .flex.items-center.space-x-4"
        );
        headerRight.insertBefore(mobileMenuButton, headerRight.firstChild);
      });
    </script>
    <script id="recording-simulation">
      document.addEventListener("DOMContentLoaded", function () {
        const recordButton = document.querySelector(".pulse-animation");
        let isRecording = false;
        recordButton.addEventListener("click", function () {
          if (!isRecording) {
            isRecording = true;
            this.classList.add("bg-red-500");
            this.classList.remove("bg-secondary");
            this.innerHTML = '<i class="ri-stop-line text-white text-3xl"></i>';
            setTimeout(() => {
              isRecording = false;
              this.classList.remove("bg-red-500");
              this.classList.add("bg-secondary");
              this.innerHTML =
                '<i class="ri-mic-line text-white text-3xl"></i>';
            }, 3000);
          }
        });
      });
    </script>
    <script id="progress-animation">
      document.addEventListener("DOMContentLoaded", function () {
        const progressBars = document.querySelectorAll('[style*="width:"]');
        const animateProgress = (entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const bar = entry.target;
              const width = bar.style.width;
              bar.style.width = "0%";
              setTimeout(() => {
                bar.style.width = width;
              }, 100);
              observer.unobserve(bar);
            }
          });
        };
        const observer = new IntersectionObserver(animateProgress, {
          threshold: 0.5,
        });
        progressBars.forEach((bar) => observer.observe(bar));
      });

      const toggleBtn = document.getElementById("profileToggle");
      const menu = document.getElementById("profileMenu");

      toggleBtn.addEventListener("click", () => {
        menu.classList.toggle("hidden");
      });

      // Ẩn menu khi click ra ngoài
      document.addEventListener("click", (e) => {
        if (!toggleBtn.contains(e.target) && !menu.contains(e.target)) {
          menu.classList.add("hidden");
        }
      });
    </script>
  </body>
</html>

