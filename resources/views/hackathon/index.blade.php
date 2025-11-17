@extends('layouts.app')

@section('content')
<div class="min-h-screen text-white">
  <!-- Hero Section -->
  <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-[#0B0C10] via-[#1F2833] to-[#0B0C10]">
          <div class="absolute inset-0 opacity-20">
              @for ($i = 0; $i < 50; $i++)
                  <div class="absolute bg-[#00FFFF] rounded-full float-animation"
                        style="width: {{ rand(1, 4) }}px; 
                              height: {{ rand(1, 4) }}px; 
                              top: {{ rand(0, 100) }}%; 
                              left: {{ rand(0, 100) }}%;
                              animation-duration: {{ rand(5, 15) }}s;">
                  </div>
              @endfor
          </div>
      </div>
      
      <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
          <div class="mb-6 flex justify-center">
              <i class="fas fa-bolt text-6xl text-[#00FFFF] animate-pulse"></i>
          </div>
          <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-gradient-to-r from-white via-[#00FFFF] to-white bg-clip-text text-transparent animate-pulse">
              Welcome to The MAIC Midnight AI Challenge 2025
          </h1>
          <p class="text-xl md:text-2xl text-gray-300 mb-4">
              Showcase your AI innovation and compete with the brightest minds!
          </p>
          <p class="text-lg text-[#00FFFF] mb-8">
              Organized by The Midnight Digital Private Limited
          </p>
          <button onclick="scrollToForm()" 
                  class="bg-[#00FFFF] text-[#0B0C10] px-10 py-4 rounded-lg text-lg font-bold hover:bg-white transition-all duration-300 hover:scale-110 hover:shadow-2xl hover:shadow-[#00FFFF]/50 transform">
              Share Your Idea Now
          </button>
      </div>
  </section>

  <!-- About Section -->
  <section class="py-20 px-4 bg-gradient-to-b from-[#1F2833] to-[#0B0C10]">
      {{-- Increased max-w to 6xl for a wider section --}}
      <div class="max-w-6xl mx-auto"> 
          <h2 class="text-4xl md:text-5xl font-bold text-center mb-10 text-[#00FFFF]">
              About the Challenge
          </h2>
          {{-- Increased padding and adjusted border style --}}
          <div class="bg-[#1F2833] p-10 rounded-3xl border border-[#00FFFF]/50 shadow-2xl">
              <p class="text-xl md:text-2xl text-gray-300 leading-relaxed text-center">
                  Midnight AI Challenge is an inter-college hackathon by 
                  <span class="text-[#00FFFF] font-bold">The Midnight Digital Private Limited</span>, 
                  focused on solving real-world problems using cutting-edge Artificial Intelligence and Machine Learning. 
                  Open to all college students across India, this is your definitive chance to 
                  showcase your innovation, collaborate with talented peers, and compete for exciting prizes and career opportunities. 
                  Whether you're developing foundational ML models, creating AI-powered applications, or exploring advanced deep learning architectures, 
                  this challenge is the ultimate platform for technical excellence and impact!
              </p>
          </div>
      </div>
  </section>

  <!--The Hackathon Journey section-->
  <section class="py-20 px-4 bg-[#0B0C10]">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-12 text-[#00FFFF]">
                <i class="fas fa-route mr-3"></i>The Hackathon Journey
            </h2>
            <p class="text-xl text-gray-400 mb-16">Your 4-Step Path from - Idea to Impact</p>
            
            <div class="relative flex justify-between items-start pt-10">
                <div class="absolute top-[calc(50%+40px)] left-0 right-0 h-1 bg-[#1F2833] md:h-2 md:top-[calc(50%+25px)]"></div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 w-full relative z-10">
                    
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 md:w-20 md:h-20 flex items-center justify-center rounded-full bg-[#1F2833] text-white text-3xl font-bold mb-4 border-4 border-[#00FFFF]/50 shadow-lg transition-transform hover:scale-105">
                            1
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-2 text-white">Idea Submission</h3>
                        <p class="text-sm text-gray-400">Pitch your innovative concept.</p>
                    </div>
                    
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 md:w-20 md:h-20 flex items-center justify-center rounded-full bg-[#1F2833] text-white text-3xl font-bold mb-4 border-4 border-[#00FFFF]/50 shadow-lg transition-transform hover:scale-105">
                            2
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-2 text-white">Idea Shortlisting</h3>
                        <p class="text-sm text-gray-400">Expert panel reviews entries.</p>
                    </div>
                    
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 md:w-20 md:h-20 flex items-center justify-center rounded-full bg-[#1F2833] text-white text-3xl font-bold mb-4 border-4 border-[#00FFFF]/50 shadow-lg transition-transform hover:scale-105">
                            3
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-2 text-white">MVP Development</h3>
                        <p class="text-sm text-gray-400">Build your Minimum Viable Product.</p>
                    </div>
                    
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 md:w-20 md:h-20 flex items-center justify-center rounded-full bg-[#00FFFF] text-[#0B0C10] text-3xl font-bold mb-4 border-4 border-white shadow-xl transition-transform hover:scale-105">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-2 text-white">Final Demo Day</h3>
                        <p class="text-sm text-gray-400">Present to judges and audience.</p>
                    </div>
                </div>
            </div>
        </div>
  </section>
        
  <!-- AI Themes Section -->
  <section class="py-20 px-4 bg-gradient-to-b from-[#0B0C10] to-[#1F2833]">
      <div class="max-w-6xl mx-auto text-center">
          <h2 class="text-4xl md:text-5xl font-bold mb-12 text-[#00FFFF]">
              <i class="fas fa-brain mr-3"></i>Choose Your Battlefield: AI Themes
          </h2>
          
          <div class="grid md:grid-cols-3 gap-6">
              
              <div class="md:col-span-2 p-8 rounded-2xl text-left border border-[#00FFFF]/30 shadow-xl transition-transform hover:scale-[1.02] duration-300 bg-[#1F2833]">
                  <div class="flex items-start">
                      {{-- Updated icon styling to match screenshot: Icon is theme color, large, and centered next to text --}}
                      <div class="text-3xl text-[#00FFFF] mr-4 pt-1">
                          <i class="fas fa-book-open"></i>
                      </div>
                      <div>
                          <h3 class="text-2xl font-bold mb-1 text-white">AI for Education</h3>
                          <p class="text-gray-400">Personalized learning, intelligent tutoring, adaptive testing platforms.</p>
                      </div>
                  </div>
              </div>

              <div class="p-8 rounded-2xl text-left border border-[#00FFFF]/30 shadow-xl transition-transform hover:scale-[1.02] duration-300 bg-[#1F2833]">
                  <div class="flex items-start">
                      {{-- Updated icon styling --}}
                      <div class="text-3xl text-[#00FFFF] mr-4 pt-1">
                          <i class="fas fa-heartbeat"></i>
                      </div>
                      <div>
                          <h3 class="text-2xl font-bold mb-1 text-white">AI for Healthcare</h3>
                          <p class="text-gray-400">Diagnostics, patient care optimization, drug discovery.</p>
                      </div>
                  </div>
              </div>
              
              <div class="p-8 rounded-2xl text-left border border-[#00FFFF]/30 shadow-xl transition-transform hover:scale-[1.02] duration-300 bg-[#1F2833]">
                  <div class="flex items-start">
                      {{-- Updated icon styling --}}
                      <div class="text-3xl text-[#00FFFF] mr-4 pt-1">
                          <i class="fas fa-leaf"></i>
                      </div>
                      <div>
                          <h3 class="text-2xl font-bold mb-1 text-white">AI for Sustainability</h3>
                          <p class="text-gray-400">Climate modeling, waste management, renewable energy optimization.</p>
                      </div>
                  </div>
              </div>

              <div class="p-8 rounded-2xl text-left border border-[#00FFFF]/30 shadow-xl transition-transform hover:scale-[1.02] duration-300 bg-[#1F2833]">
                  <div class="flex items-start">
                      {{-- Updated icon styling --}}
                      <div class="text-3xl text-[#00FFFF] mr-4 pt-1">
                          <i class="fas fa-briefcase"></i>
                      </div>
                      <div>
                          <h3 class="text-2xl font-bold mb-1 text-white">AI for Business</h3>
                          <p class="text-gray-400">Customer service automation, financial modeling, supply chain efficiency.</p>
                      </div>
                  </div>
              </div>

              <div class="p-8 rounded-2xl text-left border border-[#00FFFF]/30 shadow-xl transition-transform hover:scale-[1.02] duration-300 bg-[#1F2833]">
                  <div class="flex items-start">
                      {{-- Updated icon styling --}}
                      <div class="text-3xl text-[#00FFFF] mr-4 pt-1">
                          <i class="fas fa-palette"></i>
                      </div>
                      <div>
                          <h3 class="text-2xl font-bold mb-1 text-white">AI for Creativity</h3>
                          <p class="text-gray-400">Generative art, music composition, advanced content creation tools.</p>
                      </div>
                  </div>
              </div>
              
              <div class="md:col-span-3 p-8 rounded-2xl text-left border border-[#00FFFF]/30 shadow-xl transition-transform hover:scale-[1.01] duration-300 bg-[#1F2833] mt-6">
                  <div class="flex items-start">
                      {{-- Updated icon styling --}}
                      <div class="text-3xl text-[#00FFFF] mr-4 pt-1">
                          <i class="fas fa-home"></i>
                      </div>
                      <div>
                          <h3 class="text-2xl font-bold mb-1 text-white">AI For Real Estate and more</h3>
                          <p class="text-gray-400">Any idea that involves a concept of AI/ML/LLM wrapper is welcomed.</p>
                      </div>
                  </div>
              </div>

          </div>
      </div>
  </section>

  <!-- Prizes Section -->
  <section class="py-20 px-4 bg-[#0B0C10]">
      <div class="max-w-6xl mx-auto">
          <h2 class="text-4xl md:text-5xl font-bold mb-12 text-center text-[#00FFFF]">
              <i class="fas fa-trophy mr-3"></i>Prizes & Awards
          </h2>
          <div class="grid md:grid-cols-2 gap-10 items-center">
              
              {{-- Left Column: Detailed Awards List --}}
              <div class="space-y-4">
                  {{-- Best AI Innovation (Yellow-Gold) --}}
                  <div class="p-5 rounded-xl bg-[#0B0C10]/70 border-l-4 border-yellow-400 transition-shadow duration-300 shadow-xl hover:shadow-yellow-400/30">
                      <div class="flex items-center">
                          <i class="fas fa-medal text-2xl text-yellow-400 mr-4"></i>
                          <h3 class="text-xl font-semibold text-white">Best AI Innovation</h3>
                      </div>
                  </div>
                  
                  {{-- Most Impactful Solution (Green) --}}
                  <div class="p-5 rounded-xl bg-[#0B0C10]/70 border-l-4 border-green-400 transition-shadow duration-300 shadow-xl hover:shadow-green-400/30">
                      <div class="flex items-center">
                          <i class="fas fa-seedling text-2xl text-green-400 mr-4"></i>
                          <h3 class="text-xl font-semibold text-white">Most Impactful Solution</h3>
                      </div>
                  </div>
                  
                  {{-- Best Domain-Tech AI Application (Blue) --}}
                  <div class="p-5 rounded-xl bg-[#0B0C10]/70 border-l-4 border-blue-400 transition-shadow duration-300 shadow-xl hover:shadow-blue-400/30">
                      <div class="flex items-center">
                          <i class="fas fa-microchip text-2xl text-blue-400 mr-4"></i>
                          <h3 class="text-xl font-semibold text-white">Best Domain-Tech AI Application</h3>
                      </div>
                  </div>
                  
                  {{-- Jury's Choice Award (Orange) --}}
                  <div class="p-5 rounded-xl bg-[#0B0C10]/70 border-l-4 border-orange-400 transition-shadow duration-300 shadow-xl hover:shadow-orange-400/30">
                      <div class="flex items-center">
                          <i class="fas fa-star text-2xl text-orange-400 mr-4"></i>
                          <h3 class="text-xl font-semibold text-white">Jury's Choice Award</h3>
                      </div>
                  </div>
                  
                  <div class="pt-6">
                      <p class="text-xl font-bold bg-gradient-to-r from-[#00FFFF] to-white bg-clip-text text-transparent">
                          Plus: Certificates, Cash Prizes, and Internship Opportunities!
                      </p>
                  </div>
              </div>
              
              {{-- Right Column: Grand Prize Value (Border changed to theme blue) --}}
              <div class="hidden md:block">
                  <div class="p-2 rounded-xl border-4 border-[#00FFFF] shadow-2xl">
                      <div class="flex flex-col items-center justify-center h-80 rounded-lg p-4">
                          <p class="text-xl font-semibold text-gray-300 mb-2">
                              The Grand Prize is
                          </p>
                          <p class="text-6xl md:text-7xl font-extrabold text-[#00FFFF] animate-pulse tracking-wider">
                              ₹11,000/-
                          </p>
                          <p class="text-sm text-gray-400 pt-4">Simulated representation of the prize amount's impact.</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>

  <!-- Registration Form Section -->
  <section id="registration" class="py-20 px-4 bg-[#0B0C10]">
      <div class="max-w-3xl mx-auto">
          <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-[#00FFFF]">
            Hackathon Idea Submission
          </h2>
          <p class="text-center text-gray-400 mb-12">
              Simply fill out the form below and upload your proposal as a PDF outlining your AI problem and solution idea.
          </p>

          <div id="errorMessages" class="bg-red-500/10 border border-red-500 rounded-lg p-4 mb-6 hidden">
              <ul class="list-disc list-inside text-red-400" id="errorList"></ul>
          </div>
          
          <form id="hackathonForm" novalidate
                class="bg-gradient-to-br from-[#1F2833] to-[#0B0C10] p-8 md:p-10 rounded-2xl border-2 border-[#00FFFF]/30 shadow-2xl">
              @csrf
              
              <div class="space-y-6">
                  <div>
                      <label class="block text-sm font-semibold text-[#00FFFF] mb-2">Organization Name *</label>
                      <input type="text" name="college_name" required
                            class="w-full bg-[#0B0C10] border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-[#00FFFF] focus:outline-none focus:ring-2 focus:ring-[#00FFFF]/50 transition-all"
                            placeholder="Enter your oganization name">
                  </div>

                  <div class="grid md:grid-cols-2 gap-6">
                      <div>
                          <label class="block text-sm font-semibold text-[#00FFFF] mb-2">Team Lead First Name *</label>
                          <input type="text" name="first_name" required
                                class="w-full bg-[#0B0C10] border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-[#00FFFF] focus:outline-none focus:ring-2 focus:ring-[#00FFFF]/50 transition-all"
                                placeholder="First name">     
                      </div>
                      <div>
                          <label class="block text-sm font-semibold text-[#00FFFF] mb-2">Team Lead Last Name *</label>
                          <input type="text" name="last_name" required
                                class="w-full bg-[#0B0C10] border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-[#00FFFF] focus:outline-none focus:ring-2 focus:ring-[#00FFFF]/50 transition-all"
                                placeholder="Last name">
                      </div>
                  </div>

                  <div>
                      <label class="block text-sm font-semibold text-[#00FFFF] mb-2">Team Name *</label>
                      <input type="text" name="team_name" required
                            class="w-full bg-[#0B0C10] border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-[#00FFFF] focus:outline-none focus:ring-2 focus:ring-[#00FFFF]/50 transition-all"
                            placeholder="Your team name">
                  </div>

                  <div>
                      <div class="flex justify-between items-center mb-2">
                          <label class="block text-sm font-semibold text-[#00FFFF]">Team Member Names * (Up to 5 total, including lead)</label>
                          <button type="button" name="team_members" id="addMemberBtn" title="Add another team member"
                                  class="text-white text-xl w-6 h-6 rounded-full bg-transparent border-2 border-[#00FFFF] text-[#00FFFF] flex items-center justify-center">
                              <i class="fas fa-plus"></i>
                          </button>
                      </div>

                      <div id="teamMembersContainer" class="space-y-3">
                          </div>
                      
                      <p id="memberCountWarning" class="text-red-400 text-sm mt-2 hidden">Maximum 5 team members allowed.</p>
                  </div>
                  <div class="grid md:grid-cols-2 gap-6">
                      <div>
                          <label class="block text-sm font-semibold text-[#00FFFF] mb-2">Phone Number *</label>
                          <input type="tel" name="phone_no" maxlength="10" minlength="10"
                                class="w-full bg-[#0B0C10] border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-[#00FFFF] focus:outline-none focus:ring-2 focus:ring-[#00FFFF]/50 transition-all"
                                placeholder="10-digit mobile number">
                      </div>
                      <div>
                          <label class="block text-sm font-semibold text-[#00FFFF] mb-2">Email Address *</label>
                          <input type="email" name="email" required
                                class="w-full bg-[#0B0C10] border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-[#00FFFF] focus:outline-none focus:ring-2 focus:ring-[#00FFFF]/50 transition-all"
                                placeholder="your.email@example.com">
                      </div>
                  </div>

                  <div>
                      <label class="block text-sm font-semibold text-[#00FFFF] mb-2">
                          Upload Project Idea (PDF) *
                          <span id="openGuidelines" class="text-white ml-2 text-base font-normal opacity-75 hover:opacity-100 cursor-pointer hover:underline">
                              (Submission Guidelines)
                          </span>
                      </label>
                      <input type="file" name="project_file" accept=".pdf" required id="fileUpload" class="hidden">
                      <label for="fileUpload" 
                            class="flex items-center justify-center w-full bg-[#0B0C10] border-2 border-dashed border-gray-600 rounded-lg px-4 py-6 cursor-pointer hover:border-[#00FFFF] transition-all group">
                          <span id="fileLabel" class="text-gray-400 group-hover:text-[#00FFFF] transition-colors">
                              <i class="fas fa-upload mr-2"></i>Click to upload PDF
                          </span>
                      </label>
                  </div>

                  <button type="submit" id="Registrationformsubmission"
                          class="w-full bg-[#00FFFF] text-[#0B0C10] py-4 rounded-lg text-lg font-bold hover:bg-white transition-all duration-300 hover:shadow-2xl hover:shadow-[#00FFFF]/50 transform hover:scale-105 flex items-center justify-center">
                      <span id="buttonText">Submit Your Idea</span>
                      <i id="loadingSpinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                  </button>
              </div>
          </form>
      </div>
  </section>

  <!-- Footer -->
  <footer class="bg-[#1F2833] py-12 px-4 border-t-2 border-[#00FFFF]/30">
      <div class="max-w-6xl mx-auto text-center">
          <div class="flex items-center justify-center mb-4">
              <i class="fas fa-envelope text-[#00FFFF] mr-2"></i>
              <p class="text-gray-300">
                  For queries, email us at 
                  <a href="mailto:ai@themidnight.in" class="text-[#00FFFF] hover:underline">
                      ai@themidnight.in
                  </a>
              </p>
          </div>
          
          <div class="flex justify-center space-x-6 mb-6">
              <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer"
                  class="text-gray-400 hover:text-[#00FFFF] transition-colors transform hover:scale-110">
                  <i class="fab fa-linkedin text-2xl"></i>
              </a>
              <a href="https://instagram.com" target="_blank" rel="noopener noreferrer"
                  class="text-gray-400 hover:text-[#00FFFF] transition-colors transform hover:scale-110">
                  <i class="fab fa-instagram text-2xl"></i>
              </a>
          </div>
          
          <p class="text-gray-500 text-sm">
              © 2025 The Midnight Digital Private Limited. All rights reserved.
          </p>
      </div>
  </footer>
  </div>

  <!--Guidelines Modal-->
  <div id="guidelinesModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 opacity-0 transition-opacity duration-300">
        <div id="modalContent" class="bg-[#1F2833] text-white p-8 rounded-xl max-w-lg w-full mx-4 shadow-2xl border-2 border-[#00FFFF]/50 transform scale-95 opacity-0 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-2xl font-bold text-[#00FFFF]">Presentation Submission Requirements</h3>
                <button type="button" id="closeGuidelines" class="text-gray-400 hover:text-white text-3xl leading-none">
                    &times;
                </button>
            </div>
            <div class="space-y-4 text-gray-300">
                <p class="mb-4 font-semibold text-white">
                    Ensure your presentation has all the slides for all of the topics listed below:
                </p>

                {{-- List of mandatory/optional slides, styled to match the image's colors --}}
                <div class="space-y-3"> {{-- Increased space-y for better visual separation --}}
                    {{-- 1. Project Title (Yellow accent, dark background) --}}
                    <div class="p-3 rounded-lg flex items-center bg-[#0B0C10] border-l-4 border-yellow-400 shadow-md">
                        <i class="fas fa-wrench text-xl text-yellow-400 mr-3"></i>
                        <span class="font-semibold text-white">Project Title</span>
                    </div>

                    {{-- 2. Problem Statement (Green accent, dark background) --}}
                    <div class="p-3 rounded-lg flex items-center bg-[#0B0C10] border-l-4 border-green-400 shadow-md">
                        <i class="fas fa-question-circle text-xl text-green-400 mr-3"></i>
                        <span class="font-semibold text-white">Problem Statement</span>
                    </div>

                    {{-- 3. AI Approach/Solution (Blue accent, dark background) --}}
                    <div class="p-3 rounded-lg flex items-center bg-[#0B0C10] border-l-4 border-blue-400 shadow-md">
                        <i class="fas fa-brain text-xl text-blue-400 mr-3"></i>
                        <span class="font-semibold text-white">AI Approach/Solution</span>
                    </div>

                    {{-- 4. Target Users / Impact / Prototype (Optional) (Orange accent, dark background) --}}
                    <div class="p-3 rounded-lg flex items-center bg-[#0B0C10] border-l-4 border-orange-400 shadow-md">
                        <i class="fas fa-users text-xl text-orange-400 mr-3"></i>
                        <span class="font-semibold text-white">Target Users / Impact / Prototype (Optional)</span>
                    </div>

                    {{-- 5. Tech Stack (Optional) (Gray accent, dark background) --}}
                    <div class="p-3 rounded-lg flex items-center bg-[#0B0C10] border-l-4 border-gray-400 shadow-md">
                        <i class="fas fa-code text-xl text-gray-400 mr-3"></i>
                        <span class="font-semibold text-white">Tech Stack (Optional)</span>
                    </div>

                    {{-- 6. Team Details (Gray accent, dark background) --}}
                    <div class="p-3 rounded-lg flex items-center bg-[#0B0C10] border-l-4 border-gray-400 shadow-md">
                        <i class="fas fa-users-cog text-xl text-gray-400 mr-3"></i>
                        <span class="font-semibold text-white">Team Details (Up to 5 members)</span>
                    </div>
                    
                    {{-- 7. Maximum Slides (Pink/Purple accent, dark background) --}}
                    <div class="p-3 rounded-lg flex items-center bg-[#0B0C10] border-l-4 border-pink-400 shadow-md">
                        <i class="fas fa-mobile-alt text-xl text-pink-400 mr-3"></i>
                        <span class="font-bold text-white">Maximum 10 Slides</span>
                    </div>
                </div>

                <p class="text-sm italic pt-4 border-t border-gray-600">
                    Your entire proposal must be submitted as a single PDF presentation file.
                </p>
            </div>
            <div class="mt-6 text-right">
                <button type="button" id="modalGotIt" class="bg-[#00FFFF] text-[#0B0C10] py-2 px-6 rounded-lg font-semibold hover:bg-white transition-colors">
                    Got It!
                </button>
            </div>
        </div>
  </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let apipath = "{{ config('app.api_path') }}";

// GLOBAL FUNCTIONS for Team Member Fields -----------------------------

const maxMembers = 5; // Total max members (Lead + 4 members)
const maxInputs = maxMembers - 1; // Maximum number of input fields needed (4)
const container = document.getElementById('teamMembersContainer');


function updateMemberCount() {
    const addButton = document.getElementById('addMemberBtn');
    const warning = document.getElementById('memberCountWarning');
    const currentMemberInputs = container.querySelectorAll('input[name="team_members[]"]').length;
    
    if (!warning) return; // Exit if elements aren't loaded yet

    warning.innerHTML = `Maximum ${maxMembers} team members allowed (including the lead).`;

    if (currentMemberInputs >= maxInputs) {
        addButton.classList.add('opacity-50', 'cursor-not-allowed');
        addButton.disabled = true;
        warning.classList.remove('hidden');
    } else {
        addButton.classList.remove('opacity-50', 'cursor-not-allowed');
        addButton.disabled = false;
        warning.classList.add('hidden');
    }
    
    // Re-number fields on removal
    container.querySelectorAll('.team-member-field').forEach((field, index) => {
        const input = field.querySelector('input');
        const memberIndex = index + 1;
        input.placeholder = `Full Name of Team Member ${memberIndex}`;
    });
}

function createMemberField(index, isRemovable) {
    const newField = document.createElement('div');
    newField.classList.add('flex', 'items-center', 'space-x-3', 'team-member-field');
  
    newField.innerHTML = `
        <input type="text" name="team_members[]"
            class="w-full bg-[#0B0C10] border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-[#00FFFF] focus:outline-none focus:ring-2 focus:ring-[#00FFFF]/50 transition-all"
            placeholder="Full Name of Team Member ${index}">
        ${isRemovable ? `<button type="button" title="Remove team member"
            class="remove-member-btn text-white text-lg w-6 h-6 rounded-full bg-transparent border-2 border-red-600 hover:bg-red-700 hover:border-red-700 transition-colors flex items-center justify-center flex-shrink-0">
            <i class="fas fa-minus"></i>
        </button>` : ''}
    `;

    if (isRemovable) {
        newField.querySelector('.remove-member-btn').addEventListener('click', function() {
            newField.remove();
            updateMemberCount();
        });
    }

    container.appendChild(newField);
}
// --------------------------------------------------------------------


// Modal Logic
document.addEventListener('DOMContentLoaded', function() {
    const openBtn = document.getElementById('openGuidelines');
    const closeBtn = document.getElementById('closeGuidelines');
    const modalGotIt = document.getElementById('modalGotIt');
    const modal = document.getElementById('guidelinesModal');
    const modalContent = document.getElementById('modalContent');
    const addButton = document.getElementById('addMemberBtn');
    
    // Ensure container is initialized correctly on load
    if (container) {
        container.innerHTML = ''; 
        createMemberField(1, true); 
        updateMemberCount(); // Initial count check
    }

    // --- Modal Functions ---
    function showModal() {
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.classList.add('opacity-100');
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function hideModal() {
        modal.classList.remove('opacity-100');
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }

    // Event listeners to open/close modal
    openBtn.addEventListener('click', showModal);
    closeBtn.addEventListener('click', hideModal);
    modalGotIt.addEventListener('click', hideModal);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            hideModal();
        }
    });
    
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.style.display === 'flex') {
            hideModal();
        }
    });

    // --- Team Member Add Button Listener ---
    addButton.addEventListener('click', function() {
        const currentMemberInputs = container.querySelectorAll('input[name="team_members[]"]').length;
        const nextMemberIndex = currentMemberInputs + 1; 
        
        if (currentMemberInputs < maxInputs) {
            createMemberField(nextMemberIndex, true); 
            updateMemberCount();
        }
    });
});

// Function used by Hero button
function scrollToForm() {
    document.getElementById('registration').scrollIntoView({ behavior: 'smooth' });
}


//registration form submission
$(document).ready(function () {

   $("#hackathonForm").on("submit", function (e) {
    e.preventDefault();

        if (!validateFormFields()) {
            // Scroll to the error messages if validation fails
            $('html, body').animate({
                scrollTop: $("#errorMessages").offset().top - 100
            }, 500);
            return; // stop submission
        }


        let form = document.getElementById('hackathonForm');
        let formData = new FormData(form);

        $("#Registrationformsubmission").attr("disabled", true);
        $("#buttonText").text("Submitting...");
        $("#loadingSpinner").removeClass("hidden");

        $.ajax({
            url: apipath + "/hackathon/register",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function (response) {

                // Hide error section & reset form
                $("#errorMessages").addClass("hidden");
                $("#errorList").empty();
                $("#hackathonForm")[0].reset();
                
                // Reset file label
                $("#fileLabel").html('<i class="fas fa-upload mr-2"></i>Click to upload PDF');
                
                // FIX: Call the now global functions to reset team member fields
                const container = document.getElementById('teamMembersContainer');
                container.innerHTML = ''; 
                createMemberField(1, true); 
                updateMemberCount();


                // ✅ Show Success Popup
                Swal.fire({
                    html: `
                        <div class="min-h-[300px] bg-[#0B0C10] flex flex-col items-center justify-center p-4 rounded-2xl border-2 border-[#00FFFF] shadow-2xl shadow-[#00FFFF]/20">
                            <i class="fas fa-check-circle text-8xl text-[#00FFFF] mb-6 animate-bounce"></i>
                            <h2 class="text-3xl font-bold text-white mb-4">🎉 Thank you for registering!</h2>
                            <p class="text-xl text-[#00FFFF] mb-4">
                                Your idea has been submitted successfully for Midnight AI Challenge 2025!
                            </p>
                            <p class="text-gray-300 mb-6">
                                We'll review your submission and get back to you soon.
                                Check Website for further updates.
                            </p>
                            <a href=""{{ route('hackathon.index') }}"" 
                                class="bg-[#00FFFF] text-[#0B0C10] px-6 py-3 rounded-lg font-semibold hover:bg-white transition-all duration-300 hover:shadow-lg hover:shadow-[#00FFFF]/50">
                                Back to Home
                            </a>
                        </div>
                    `,
                    showConfirmButton: false,
                    background: "transparent",
                    allowOutsideClick: false,
                });

                // Re-enable submit button
                $("#Registrationformsubmission").attr("disabled", false);
                $("#buttonText").text("Submit Another Idea");
                $("#loadingSpinner").addClass("hidden");
            },

            error: function (xhr) {

                $("#errorList").empty();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $("#errorList").append(`<li>${value}</li>`);
                    });
                    $("#errorMessages").removeClass("hidden");
                    $('html, body').animate({
                        scrollTop: $("#errorMessages").offset().top - 100
                    }, 500);
                }

                $("#Registrationformsubmission").attr("disabled", false);
                $("#buttonText").text("Submit Your Idea");
                $("#loadingSpinner").addClass("hidden");
            }
        });

    });

});

// Update file label on change
document.getElementById('fileUpload').addEventListener('change', function() {
    const fileLabel = document.getElementById('fileLabel');
    if (this.files.length > 0) {
        fileLabel.innerHTML = `<i class="fas fa-file-pdf mr-2 text-green-400"></i>${this.files[0].name}`;
        // Remove error border if a file is selected
        $('[for="fileUpload"]').removeClass("border-red-500");
    } else {
        fileLabel.innerHTML = '<i class="fas fa-upload mr-2"></i>Click to upload PDF';
    }
});


//Validation
function validateFormFields() {
    let isValid = true;
    let errorMessages = [];
    
    // Reset previous errors
    $("#hackathonForm .border-red-500").removeClass("border-red-500"); 
    $('[for="fileUpload"]').removeClass("border-red-500"); 

    // Find ALL required fields (which no longer includes team_members)
    $("#hackathonForm [required]").each(function () {
        let input = $(this);
        let inputName = input.attr("name");
        let inputValue = input.val().trim();
        
        // 1. Basic required validation
        if (!inputValue && !input.is(':file')) {
            isValid = false;
            input.addClass("border-red-500"); 
        }

        // 2. File upload validation
        if (input.is(':file')) {
            if (input.get(0).files.length === 0) {
                isValid = false;
                $('[for="fileUpload"]').addClass("border-red-500");
            }
        }
    });
    
    // Validation for Phone Number (which is not marked as required="required" in the HTML)
    let phoneInput = $('[name="phone_no"]');
    let phoneValue = phoneInput.val().trim();
    const phoneRegex = /^[6789]\d{9}$/; 

    // Since the HTML input does not have `required`, we handle it manually here to treat it as required based on the visual field label.
    if (!phoneValue) {
        isValid = false;
        phoneInput.addClass("border-red-500");
        // Only push if the error isn't already there from other checks
        if (!errorMessages.some(msg => msg.includes("Phone Number field is required"))) {
            //  errorMessages.push("<li>The Phone Number field is required.</li>");
        }
        
    } else if (!phoneRegex.test(phoneValue)) {
        isValid = false;
        phoneInput.addClass("border-red-500");
        errorMessages.push("<li>Please enter a valid 10-digit phone number starting with 6, 7, 8, or 9.</li>");
    }

    // Validation for Email (which is marked as required)
    let emailInput = $('[name="email"]');
    let emailValue = emailInput.val().trim();
    if (emailValue) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailValue)) {
            isValid = false;
            emailInput.addClass("border-red-500");
            errorMessages.push("<li>Please enter a valid email address.</li>");
        }
    }


    let errorList = $("#errorList");
    errorList.empty();
    
    // Add generic missing field error for standard required inputs
    const standardMissingFields = $("#hackathonForm [required].border-red-500").length;
    
    if (standardMissingFields > 0) {
         if (!errorMessages.some(msg => msg.includes("Please fill out all required fields"))) {
             errorMessages.unshift("<li>Please fill out all standard required fields.</li>");
         }
    }
    
    // Display all collected error messages
    if (errorMessages.length > 0) {
        let uniqueErrors = [...new Set(errorMessages)];
        uniqueErrors.forEach(msg => errorList.append(msg));
        $("#errorMessages").removeClass("hidden");
        isValid = false; 
    } else {
        $("#errorMessages").addClass("hidden");
    }
    
    return isValid;
}

</script>
@endsection

