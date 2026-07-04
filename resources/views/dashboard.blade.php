<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gian | Interactive Developer Dashboard</title>
    <!-- Tailwind CSS Via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Alpine.js for front-end interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        @keyframes twinkle {
            0%, 100% { opacity: 0.2; transform: scale(0.8); }
            50% { opacity: 1; transform: scale(1.2); }
        }
        .star {
            position: absolute;
            background-color: white;
            border-radius: 50%;
            animation: twinkle 4s infinite ease-in-out;
        }
    </style>
</head>
<body class="relative bg-gradient-to-b from-[#070b14] via-[#0b111e] to-[#111827] text-gray-300 min-h-screen flex flex-col items-center justify-start pb-16 overflow-x-hidden" 
      x-data="{ 
          currentTab: 'about', 
          contactModal: false,
          toastMessage: '',
          showToast: false,
          triggerToast(msg) {
              this.toastMessage = msg;
              this.showToast = true;
              setTimeout(() => { this.showToast = false; }, 3000);
          },
          copyText(text, label) {
              navigator.clipboard.writeText(text);
              this.triggerToast('Copied ' + label + ' to clipboard!');
          }
      }">

    <!-- Twinkling Starry Night Layer -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden opacity-60">
        <div class="star w-0.5 h-0.5 top-[5%] left-[12%]" style="animation-delay: 0s;"></div>
        <div class="star w-1 h-1 top-[22%] left-[48%]" style="animation-delay: 1.2s;"></div>
        <div class="star w-0.5 h-0.5 top-[14%] left-[82%]" style="animation-delay: 0.4s;"></div>
        <div class="star w-1.5 h-1.5 top-[38%] left-[18%]" style="animation-delay: 1.8s; box-shadow: 0 0 6px #fff;"></div>
        <div class="star w-0.5 h-0.5 top-[52%] left-[64%]" style="animation-delay: 2.5s;"></div>
        <div class="star w-1 h-1 top-[72%] left-[8%]" style="animation-delay: 0.9s;"></div>
        <div class="star w-0.5 h-0.5 top-[88%] left-[76%]" style="animation-delay: 1.5s;"></div>
        <div class="star w-1.5 h-1.5 top-[61%] left-[89%]" style="animation-delay: 3s; box-shadow: 0 0 5px #6366f1;"></div>
        <div class="star w-0.5 h-0.5 top-[47%] left-[31%]" style="animation-delay: 0.2s;"></div>
        <div class="star w-1 h-1 top-[28%] left-[93%]" style="animation-delay: 2.1s;"></div>
    </div>

    <!-- Global Top Bar Navigation -->
    <div class="w-full bg-[#111827]/80 backdrop-blur-md border-b border-gray-800/60 py-3 px-6 flex items-center justify-center mb-10 shadow-md relative z-10">
        <div class="w-full max-w-4xl flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-5 h-5 rounded bg-indigo-500/20 flex items-center justify-center border border-indigo-500/40">
                    <div class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></div>
                </div>
                <span class="text-sm font-medium text-gray-200 font-mono">Gian | Dashboard</span>
            </div>
            <span class="text-xs font-mono text-indigo-400 bg-indigo-950/50 px-2 py-0.5 rounded border border-indigo-900/40">Status: Active</span>
        </div>
    </div>

    <!-- Main Workspace Container -->
    <div class="w-full max-w-4xl space-y-6 px-4 box-border relative z-10">
        
        <!-- 1. Profile Bio Header Block -->
        <div class="bg-[#111827]/90 backdrop-blur-md border border-gray-800 rounded-2xl p-6 flex flex-col sm:flex-row items-center sm:items-start gap-6 shadow-xl w-full overflow-hidden">
            <div class="w-28 h-28 rounded-2xl overflow-hidden bg-gray-800 flex-shrink-0 border-2 border-indigo-500/30 shadow-md group">
                <img src="{{ asset('gian.png.jpg') }}" alt="Gian Profile" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            </div>
            
            <div class="flex-1 text-center sm:text-left space-y-3 min-w-0 w-full">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 flex-wrap">
                    <h1 class="text-3xl font-bold text-white tracking-wide truncate">
                        Hi, I'm <span class="text-[#6366f1]">Gian</span>
                    </h1>
                    
                    <button @click="contactModal = true"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs rounded-lg shadow-md transition-all duration-300 hover:scale-[1.03] cursor-pointer flex items-center justify-center gap-1.5 self-center sm:self-auto flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0l-7.5-4.615a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        Contact Details
                    </button>
                </div>
                
                <p class="text-xs font-mono text-indigo-400 tracking-wider uppercase bg-indigo-950/40 inline-block px-2.5 py-1 rounded-md border border-indigo-900/50 break-words">
                    Grade 12 | ICT Programming Student
                </p>
                <p class="text-gray-400 text-sm leading-relaxed max-w-2xl pt-1 break-words">
                    An ICT student passionate about building performant backend engines and structural databases. Currently honing real-world skills across routing patterns, schema creation, and database integration rules.
                </p>
            </div>
        </div>

        <!-- 2. Display View Nav Links -->
        <div class="bg-[#111827]/70 backdrop-blur-md border border-gray-800/80 rounded-xl p-1.5 flex items-center justify-between gap-2 w-full">
            <button @click="currentTab = 'about'"
                :class="currentTab === 'about' ? 'bg-[#6366f1] text-white shadow-lg' : 'text-gray-400 hover:bg-indigo-600/10 hover:text-indigo-400'"
                class="w-1/2 py-3 px-4 font-semibold text-sm rounded-lg transition-all duration-300 cursor-pointer text-center truncate">
                About Me
            </button>
            
            <button @click="currentTab = 'hobbies'"
                :class="currentTab === 'hobbies' ? 'bg-[#6366f1] text-white shadow-lg' : 'text-gray-400 hover:bg-indigo-600/10 hover:text-indigo-400'"
                class="w-1/2 py-3 px-4 font-semibold text-sm rounded-lg transition-all duration-300 cursor-pointer text-center truncate">
                Hobbies/Practicing
            </button>
        </div>

        <!-- 3. Primary Info Render Switching -->
        
        <!-- View 1: About Me Card Section -->
        <div x-show="currentTab === 'about'" x-transition class="bg-[#111827]/90 backdrop-blur-md border border-gray-800 rounded-2xl p-6 shadow-xl space-y-6 w-full overflow-hidden">
            <h2 class="text-xl font-bold text-white tracking-wide">About Me</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-indigo-300">Hardworking Student</p>
                    <p class="text-xs text-gray-400 mt-1">Dedicated Grade 12 ICT student striving to balance academic excellence with hands-on computer programming labs and software execution tasks.</p>
                </div>
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-purple-300">Anime Enthusiast</p>
                    <p class="text-xs text-gray-400 mt-1">I enjoy watching anime during my downtime, drawing creative inspiration from intricate world-building, high-energy storytelling, and complex animation styles.</p>
                </div>
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-emerald-300">Sports & Athletics</p>
                    <p class="text-xs text-gray-400 mt-1">Active badminton player. Engaging in sports helps me keep a clear mind, stay sharp under pressure, and maintain high physical fitness levels outside of screen time.</p>
                </div>
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-amber-300">Kind-Hearted & Respectful</p>
                    <p class="text-xs text-gray-400 mt-1">I believe in treating everyone with respect, helping my peers whenever possible, and bringing a positive, supportive attitude to both teamwork and classroom environments.</p>
                </div>
            </div>
        </div>

        <!-- View 2: Personal Focus Areas / Updated Grid Section from image_2223c5.png -->
        <div x-show="currentTab === 'hobbies'" x-transition class="bg-[#111827]/90 backdrop-blur-md border border-gray-800 rounded-2xl p-6 shadow-xl space-y-6 w-full overflow-hidden">
            <h2 class="text-xl font-bold text-white tracking-wide">Hobbies/Practicing</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-indigo-300">Practicing PHP</p>
                    <p class="text-xs text-gray-400 mt-1">Writing custom scripts, handling server-side logic, and connecting clean databases to make processing data smoother and faster.</p>
                </div>
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-emerald-300">Practicing Laravel Framework</p>
                    <p class="text-xs text-gray-400 mt-1">Exploring MVC patterns, modern database migrations, and clean routing structures to build solid backend projects.</p>
                </div>
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-amber-300">Watching Movies</p>
                    <p class="text-xs text-gray-400 mt-1">Taking a break to enjoy movies, which keeps me refreshed and inspired by different cinematic stories after typing out code.</p>
                </div>
                <div class="bg-[#151f32]/80 border border-gray-800/60 rounded-xl p-5 hover:border-indigo-500 hover:bg-[#18263f] transition-all duration-300 min-w-0">
                    <p class="text-sm font-medium text-purple-300">Reading Manhwa</p>
                    <p class="text-xs text-gray-400 mt-1">Following my favorite webtoons and tracking new comic releases during my free time for entertainment and creative artwork.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- 4. Pop-up Contact Details Modal Panel Framework -->
    <div x-show="contactModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm transition-opacity overflow-y-auto"
         x-transition style="display: none;">
        
        <div @click.away="contactModal = false" 
             class="bg-[#111827] border border-gray-800 rounded-2xl w-full max-w-md p-6 shadow-2xl space-y-5 relative my-auto">
            
            <div class="flex items-center justify-between border-b border-gray-800 pb-3">
                <h3 class="text-lg font-bold text-white tracking-wide">Contact Node Registry</h3>
                <button @click="contactModal = false" class="text-gray-400 hover:text-white transition-colors cursor-pointer text-xl font-bold">&times;</button>
            </div>
            
            <div class="space-y-3.5">
                <!-- Real Address Email Component -->
                <div class="bg-[#151f32] border border-gray-800 rounded-xl p-4 flex items-center justify-between gap-3 w-full min-w-0">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <div class="text-indigo-400 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0l-7.5-4.615a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] text-gray-500 font-mono uppercase tracking-wider">Mail Routing Target</p>
                            <p class="text-sm font-medium text-gray-200 break-all font-mono">gian@gmail.com</p>
                        </div>
                    </div>
                    <button @click="copyText('gian@gmail.com', 'email address')" class="text-gray-500 hover:text-indigo-400 p-2 rounded-lg bg-[#0b0f19] border border-gray-800/80 hover:border-indigo-900 transition-all flex-shrink-0 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H5.25m11.9-3.664A2.25 2.25 0 0 0 15 2.25h-1.5a2.25 2.25 0 0 0-2.25 2.25v1.5a2.25 2.25 0 0 0 2.25 2.25H15a2.25 2.25 0 0 0 2.25-2.25V3.75m0 20.25V14.25c0-.621-.504-1.125-1.125-1.125h-9.75A1.125 1.125 0 0 0 3 14.25v6.875c0 .621.504 1.125 1.125 1.125h9.75a1.125 1.125 0 0 0 1.125-1.125Z" />
                        </svg>
                    </button>
                </div>

                <!-- Real Phone Call Component -->
                <div class="bg-[#151f32] border border-gray-800 rounded-xl p-4 flex items-center justify-between gap-3 w-full min-w-0">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <div class="text-emerald-400 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-1.514 2.02a13.784 13.784 0 0 1-6.551-6.551l2.02-1.514c.361-.272.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v1.25Z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] text-gray-500 font-mono uppercase tracking-wider">Dial Telephony Gateway</p>
                            <p class="text-sm font-medium text-gray-200 break-all font-mono">09523124161</p>
                        </div>
                    </div>
                    <button @click="copyText('09523124161', 'phone network string')" class="text-gray-500 hover:text-emerald-400 p-2 rounded-lg bg-[#0b0f19] border border-gray-800/80 hover:border-emerald-900 transition-all flex-shrink-0 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H5.25m11.9-3.664A2.25 2.25 0 0 0 15 2.25h-1.5a2.25 2.25 0 0 0-2.25 2.25v1.5a2.25 2.25 0 0 0 2.25 2.25H15a2.25 2.25 0 0 0 2.25-2.25V3.75m0 20.25V14.25c0-.621-.504-1.125-1.125-1.125h-9.75A1.125 1.125 0 0 0 3 14.25v6.875c0 .621.504 1.125 1.125 1.125h9.75a1.125 1.125 0 0 0 1.125-1.125Z" />
                        </svg>
                    </button>
                </div>
            </div>

            <button @click="contactModal = false"
                    class="w-full py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white font-medium text-sm rounded-xl transition-all cursor-pointer font-mono text-xs uppercase tracking-wider">
                [Terminate Link]
            </button>
        </div>
    </div>

    <!-- 5. Reactive Toast Notification Alert Box System Wrapper -->
    <div x-show="showToast" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="fixed bottom-6 right-6 z-50 bg-gradient-to-r from-indigo-950 to-slate-900 border border-indigo-500/40 text-gray-200 px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 font-mono text-xs max-w-sm"
         style="display: none;">
        <div class="w-2 h-2 rounded-full bg-indigo-400 animate-ping"></div>
        <span x-text="toastMessage"></span>
    </div>

</body>
</html>