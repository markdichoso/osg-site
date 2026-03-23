<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Citizen's Charter - Office of the Solicitor General</title>
  <style>
    @media (max-width: 768px) {
      .container {
        padding-left: 1rem;
        padding-right: 1rem;
      }

      h2 {
        font-size: 1.875rem !important;
      }

      h3 {
        font-size: 1.5rem !important;
      }

      p {
        font-size: 1rem !important;
      }

      .nav-item {
        width: 100%;
      }

      .nav-dropdown {
        position: static !important;
        width: 100% !important;
        margin-top: 0.5rem;
      }

      .footer-grid {
        grid-template-columns: repeat(1, 1fr) !important;
      }

      .card-grid {
        grid-template-columns: repeat(1, 1fr) !important;
      }

      .button-group {
        flex-direction: column;
        gap: 1rem;
      }

      .button-group button {
        width: 100%;
      }

      .tab-buttons {
        flex-direction: column !important;
      }

      .tab-buttons button {
        width: 100% !important;
      }
    }

    @media (min-width: 769px) and (max-width: 1024px) {
      .container {
        padding-left: 2rem;
        padding-right: 2rem;
      }

      .card-grid {
        grid-template-columns: repeat(2, 1fr) !important;
      }

      .footer-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 2rem;
      }
    }

    .nav-item:hover .nav-dropdown {
      display: block;
    }

    img {
      max-width: 100%;
      height: auto;
    }

    .container {
      width: 100%;
      margin-left: auto;
      margin-right: auto;
      max-width: 1280px;
    }

    section {
      padding: 4rem 1rem;
    }

    @media (max-width: 640px) {
      section {
        padding: 2rem 1rem;
      }
    }

    .nav-dropdown {
      opacity: 0;
      visibility: hidden;
      transform: translateY(-10px);
      transition: all 0.3s ease;
    }

    .nav-item:hover .nav-dropdown {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    @media (max-width: 1024px) {
      .nav-dropdown {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        background: rgba(255, 255, 255, 0.1);
        margin-top: 0.5rem;
        padding: 0.5rem;
        border-radius: 0.5rem;
      }

      #nav-menu {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #1e3a8a;
        padding: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      }

      #nav-menu.hidden {
        display: none;
      }

      #nav-menu:not(.hidden) {
        display: flex;
        flex-direction: column;
      }

      #nav-menu .nav-item {
        width: 100%;
      }

      #nav-menu .nav-item>a {
        padding: 0.75rem 0;
      }

      #nav-menu .space-x-8> :not([hidden])~ :not([hidden]) {
        margin-left: 0;
        margin-top: 0.5rem;
      }
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }

    .service-item {
      transition: all 0.3s ease;
    }

    .service-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .expandable-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .expandable-content.expanded {
      max-height: 1000px;
    }
  </style>
  <script src="https://cdn.tailwindcss.com/3.4.16">
  </script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: "#1e3a8a",
            secondary: "#fbbf24"
          },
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
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
  <style>
    :where([class^="ri-"])::before {
      content: "\f3c2";
    }
  </style>
</head>

<body class="bg-gray-50 font-['Inter']">

  <header class="bg-white shadow-lg sticky top-0 z-50">
    <div class="bg-primary text-white py-2">
      <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row justify-between items-center text-sm space-y-2 sm:space-y-0">
        <div class="flex items-center space-x-4">
          <span>Republic of the Philippines</span>
          <span>|</span>
          <span>Department of Justice</span>
        </div>
        <div id="live-datetime" class="font-medium"></div>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 py-4">
      <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
        <div class="flex items-center space-x-4">
          <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full overflow-hidden">
            <img src="https://readdy.ai/api/search-image?query=modern%20minimalist%20government%20building%20logo%20symbol%20with%20clean%20lines%20and%20professional%20appearance%2C%20white%20background&width=64&height=64&seq=logo1&orientation=squarish" alt="OSG Logo" class="w-full h-full object-cover">
          </div>
          <div>
            <h1 class="text-2xl font-bold text-primary font-['Outfit']">Office of the Solicitor General</h1>
            <p class="text-gray-600 text-sm">Republic of the Philippines</p>
          </div>
        </div>
        <div class="flex items-center space-x-4">
          <div class="relative">
            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
              <i class="ri-search-line text-gray-400"></i>
            </div>
          </div>
          <button class="bg-secondary text-white px-6 py-2 rounded-button font-medium hover:bg-yellow-500 transition-colors !rounded-button whitespace-nowrap">
            Quick Access
          </button>
        </div>
      </div>
    </div>

    <nav class="bg-primary text-white">
      <div class="container mx-auto px-4">
        <div class="relative">
          <button id="mobile-menu-button" class="lg:hidden w-10 h-10 flex items-center justify-center text-white">
            <i class="ri-menu-line text-2xl"></i>
          </button>
          <ul class="hidden lg:flex space-x-8" id="nav-menu">
            <li class="nav-item relative">
              <a href="https://readdy.ai/home/92f3aa74-4b55-46b0-9654-a9c8030ae25b/a5c270ba-6bbc-4d82-b8f8-9b0049635634" data-readdy="true" class="block py-4 hover:text-secondary transition-colors">Home</a>
            </li>
            <li class="nav-item relative">
              <a href="#" class="block py-4 hover:text-secondary transition-colors flex items-center">
                About OSG
                <div class="w-4 h-4 ml-1 flex items-center justify-center">
                  <i class="ri-arrow-down-s-line"></i>
                </div>
              </a>
              <div class="nav-dropdown absolute top-full left-0 bg-white text-gray-800 shadow-lg rounded-lg py-2 w-64">
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Mission & Vision</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">History</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Organizational Structure</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Office Directory</a>
              </div>
            </li>
            <li class="nav-item relative">
              <a href="#" class="block py-4 hover:text-secondary transition-colors flex items-center">
                Leadership
                <div class="w-4 h-4 ml-1 flex items-center justify-center">
                  <i class="ri-arrow-down-s-line"></i>
                </div>
              </a>
              <div class="nav-dropdown absolute top-full left-0 bg-white text-gray-800 shadow-lg rounded-lg py-2 w-64">
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Current Solicitor General</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Past Solicitors General</a>
              </div>
            </li>
            <li class="nav-item relative">
              <a href="#" class="block py-4 hover:text-secondary transition-colors flex items-center">
                Services
                <div class="w-4 h-4 ml-1 flex items-center justify-center">
                  <i class="ri-arrow-down-s-line"></i>
                </div>
              </a>
              <div class="nav-dropdown absolute top-full left-0 bg-white text-gray-800 shadow-lg rounded-lg py-2 w-64">
                <a href="#" class="block px-4 py-2 hover:bg-gray-100 bg-gray-100 font-medium">Citizen's Charter</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Special Committee on Naturalization</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Gender & Development</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Open Data</a>
              </div>
            </li>
            <li class="nav-item relative">
              <a href="#" class="block py-4 hover:text-secondary transition-colors flex items-center">
                Transparency
                <div class="w-4 h-4 ml-1 flex items-center justify-center">
                  <i class="ri-arrow-down-s-line"></i>
                </div>
              </a>
              <div class="nav-dropdown absolute top-full left-0 bg-white text-gray-800 shadow-lg rounded-lg py-2 w-64">
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Procurement</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Public Bidding</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Awarded Contracts</a>
              </div>
            </li>
            <li class="nav-item relative">
              <a href="#" class="block py-4 hover:text-secondary transition-colors">Gallery</a>
            </li>
            <li class="nav-item relative">
              <a href="#" class="block py-4 hover:text-secondary transition-colors">Contact</a>
            </li>
          </ul>
        </div>
    </nav>
  </header>

  <section class="bg-white py-6 border-b border-gray-200">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between">
        <nav class="text-sm text-gray-600">
          <a href="https://readdy.ai/home/92f3aa74-4b55-46b0-9654-a9c8030ae25b/a5c270ba-6bbc-4d82-b8f8-9b0049635634" data-readdy="true" class="hover:text-primary transition-colors">Home</a>
          <span class="mx-2">/</span>
          <a href="#" class="hover:text-primary transition-colors">Services</a>
          <span class="mx-2">/</span>
          <span class="text-primary font-medium">Citizen's Charter</span>
        </nav>
        <a href="https://readdy.ai/home/92f3aa74-4b55-46b0-9654-a9c8030ae25b/a5c270ba-6bbc-4d82-b8f8-9b0049635634" data-readdy="true" class="flex items-center text-primary hover:text-blue-700 transition-colors">
          <div class="w-4 h-4 flex items-center justify-center mr-2">
            <i class="ri-arrow-left-line"></i>
          </div>
          Back to Home
        </a>
      </div>
    </div>
  </section>

  <section class="relative py-20" style="background-image: url('https://readdy.ai/api/search-image?query=professional%20Philippine%20government%20office%20interior%20with%20elegant%20marble%20columns%20and%20formal%20architecture%2C%20modern%20service%20counter%20with%20Philippine%20flag%20and%20official%20seals%2C%20clean%20administrative%20environment%20with%20natural%20lighting%2C%20high%20quality%20photography%20showing%20public%20service%20excellence&width=1920&height=600&seq=charter-hero&orientation=landscape'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-r from-white via-white/95 to-white/80"></div>
    <div class="container mx-auto px-4 relative">
      <div class="max-w-3xl">
        <h1 class="text-5xl font-bold text-primary mb-6 font-['Playfair_Display']">Citizen's Charter</h1>
        <p class="text-xl text-gray-700 mb-8 leading-relaxed">Our commitment to transparent, efficient, and quality public service delivery. This charter outlines our service standards, procedures, and commitments to serve the Filipino people with excellence and integrity.</p>
        <div class="flex flex-wrap gap-4">
          <button class="bg-primary text-white px-8 py-3 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap flex items-center">
            <div class="w-5 h-5 flex items-center justify-center mr-2">
              <i class="ri-download-line"></i>
            </div>
            Download PDF Charter
          </button>
          <button class="border-2 border-primary text-primary px-8 py-3 rounded-button font-medium hover:bg-primary hover:text-white transition-colors !rounded-button whitespace-nowrap flex items-center">
            <div class="w-5 h-5 flex items-center justify-center mr-2">
              <i class="ri-printer-line"></i>
            </div>
            Print Version
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 bg-white">
    <div class="container mx-auto px-4">
      <div class="mb-12">
        <div class="flex flex-wrap justify-center gap-2 tab-buttons">
          <button class="tab-btn px-6 py-3 rounded-full font-medium transition-all !rounded-button whitespace-nowrap active" data-tab="frontline">
            Frontline Services
          </button>
          <button class="tab-btn px-6 py-3 rounded-full font-medium transition-all !rounded-button whitespace-nowrap" data-tab="internal">
            Internal Services
          </button>
          <button class="tab-btn px-6 py-3 rounded-full font-medium transition-all !rounded-button whitespace-nowrap" data-tab="external">
            External Services
          </button>
        </div>
      </div>

      <div id="frontline" class="tab-content active">
        <div class="mb-8">
          <h2 class="text-3xl font-bold text-primary mb-4 font-['Playfair_Display']">Frontline Services</h2>
          <p class="text-gray-600 mb-8">Public-facing services with clear timelines and service standards designed to serve citizens efficiently and effectively.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-file-text-line text-primary text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Legal Opinion Requests</h3>
                  <p class="text-sm text-gray-500">Government agencies and officials</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="service-1">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="service-1" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-green-700 font-medium">15-30 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Requirements</h4>
                  <ul class="text-gray-600 space-y-1 text-sm">
                    <li>• Formal written request from authorized government official</li>
                    <li>• Complete background information and relevant documents</li>
                    <li>• Specific legal questions to be addressed</li>
                  </ul>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Legal Advisory Division</p>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Contact Information</h4>
                  <p class="text-gray-600 text-sm">Email: legal.advisory@osg.gov.ph | Tel: (02) 8818-9005</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-passport-line text-green-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Naturalization Applications</h3>
                  <p class="text-sm text-gray-500">Citizenship application processing</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="service-2">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="service-2" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-2"></div>
                    <span class="text-yellow-700 font-medium">6-12 months</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Requirements</h4>
                  <ul class="text-gray-600 space-y-1 text-sm">
                    <li>• Completed application form</li>
                    <li>• Birth certificate and supporting documents</li>
                    <li>• Character references and clearances</li>
                    <li>• Proof of continuous residence</li>
                  </ul>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Fees</h4>
                  <p class="text-gray-600 text-sm">₱50,000 filing fee + additional processing charges</p>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Special Committee on Naturalization</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-information-line text-purple-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Public Information Requests</h3>
                  <p class="text-sm text-gray-500">Access to public documents</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="service-3">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="service-3" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-green-700 font-medium">5-15 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Requirements</h4>
                  <ul class="text-gray-600 space-y-1 text-sm">
                    <li>• Written request specifying documents needed</li>
                    <li>• Valid identification</li>
                    <li>• Purpose of request</li>
                  </ul>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Records Management Division</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-feedback-line text-red-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Complaints and Feedback</h3>
                  <p class="text-sm text-gray-500">Service feedback and grievances</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="service-4">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="service-4" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-green-700 font-medium">3-7 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Requirements</h4>
                  <ul class="text-gray-600 space-y-1 text-sm">
                    <li>• Written complaint or feedback form</li>
                    <li>• Contact information</li>
                    <li>• Details of the concern or suggestion</li>
                  </ul>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Public Affairs and Information Office</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div id="internal" class="tab-content">
        <div class="mb-8">
          <h2 class="text-3xl font-bold text-primary mb-4 font-['Playfair_Display']">Internal Services</h2>
          <p class="text-gray-600 mb-8">Administrative processes and internal operations that support our organization's efficiency and effectiveness.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-user-add-line text-indigo-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Personnel Recruitment</h3>
                  <p class="text-sm text-gray-500">Internal hiring processes</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="internal-1">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="internal-1" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-2"></div>
                    <span class="text-yellow-700 font-medium">30-60 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Human Resources Division</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-shopping-cart-line text-teal-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Procurement Services</h3>
                  <p class="text-sm text-gray-500">Internal procurement processes</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="internal-2">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="internal-2" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-2"></div>
                    <span class="text-yellow-700 font-medium">15-45 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Procurement and Supply Division</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-funds-line text-orange-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Budget Management</h3>
                  <p class="text-sm text-gray-500">Financial planning and allocation</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="internal-3">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="internal-3" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-green-700 font-medium">10-20 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Finance and Budget Division</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-computer-line text-pink-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">IT Support Services</h3>
                  <p class="text-sm text-gray-500">Technical support and maintenance</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="internal-4">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="internal-4" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-green-700 font-medium">1-5 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Responsible Unit</h4>
                  <p class="text-gray-600 text-sm">Information Technology Division</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div id="external" class="tab-content">
        <div class="mb-8">
          <h2 class="text-3xl font-bold text-primary mb-4 font-['Playfair_Display']">External Services</h2>
          <p class="text-gray-600 mb-8">Inter-agency collaborations and partnerships that enhance our service delivery and legal effectiveness.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-government-line text-blue-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Inter-Agency Legal Coordination</h3>
                  <p class="text-sm text-gray-500">Legal support for government agencies</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="external-1">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="external-1" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-green-700 font-medium">7-21 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Partner Agencies</h4>
                  <p class="text-gray-600 text-sm">Department of Justice, Supreme Court, Court of Appeals</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-global-line text-green-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">International Legal Cooperation</h3>
                  <p class="text-sm text-gray-500">Cross-border legal assistance</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="external-2">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="external-2" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-2"></div>
                    <span class="text-yellow-700 font-medium">30-90 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Partner Organizations</h4>
                  <p class="text-gray-600 text-sm">ASEAN Legal Cooperation, International Court of Justice</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-scales-3-line text-purple-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Legal Training Programs</h3>
                  <p class="text-sm text-gray-500">Capacity building initiatives</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="external-3">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="external-3" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-green-700 font-medium">15-30 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Target Participants</h4>
                  <p class="text-gray-600 text-sm">Government lawyers, legal officers, law enforcement</p>
                </div>
              </div>
            </div>
          </div>

          <div class="service-item bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                  <div class="w-6 h-6 flex items-center justify-center">
                    <i class="ri-shield-check-line text-red-600 text-xl"></i>
                  </div>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">Anti-Corruption Initiatives</h3>
                  <p class="text-sm text-gray-500">Collaborative integrity programs</p>
                </div>
              </div>
              <button class="expand-btn text-primary hover:text-blue-700 transition-colors" data-target="external-4">
                <div class="w-6 h-6 flex items-center justify-center">
                  <i class="ri-add-line expand-icon"></i>
                </div>
              </button>
            </div>
            <div id="external-4" class="expandable-content mt-4">
              <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Processing Time</h4>
                  <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-2"></div>
                    <span class="text-yellow-700 font-medium">20-45 working days</span>
                  </div>
                </div>
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Partner Agencies</h4>
                  <p class="text-gray-600 text-sm">Ombudsman, Sandiganbayan, Anti-Money Laundering Council</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div>
          <h2 class="text-3xl font-bold text-primary mb-6 font-['Playfair_Display']">Service Commitments</h2>
          <div class="bg-white rounded-xl p-8 shadow-sm">
            <div class="space-y-6">
              <div class="flex items-start">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-4 mt-1">
                  <div class="w-4 h-4 flex items-center justify-center">
                    <i class="ri-check-line text-green-600"></i>
                  </div>
                </div>
                <div>
                  <h3 class="font-semibold text-gray-900 mb-2">Quality Service Delivery</h3>
                  <p class="text-gray-600">We commit to providing accurate, timely, and professional legal services that meet the highest standards of excellence.</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4 mt-1">
                  <div class="w-4 h-4 flex items-center justify-center">
                    <i class="ri-time-line text-blue-600"></i>
                  </div>
                </div>
                <div>
                  <h3 class="font-semibold text-gray-900 mb-2">Timely Response</h3>
                  <p class="text-gray-600">All service requests will be acknowledged within 24 hours and processed within the specified timeframes.</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-4 mt-1">
                  <div class="w-4 h-4 flex items-center justify-center">
                    <i class="ri-shield-check-line text-purple-600"></i>
                  </div>
                </div>
                <div>
                  <h3 class="font-semibold text-gray-900 mb-2">Transparency & Accountability</h3>
                  <p class="text-gray-600">We maintain transparency in our processes and are accountable for the quality of our services.</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-4 mt-1">
                  <div class="w-4 h-4 flex items-center justify-center">
                    <i class="ri-customer-service-line text-orange-600"></i>
                  </div>
                </div>
                <div>
                  <h3 class="font-semibold text-gray-900 mb-2">Customer-Centric Approach</h3>
                  <p class="text-gray-600">Our services are designed with the client's needs in mind, ensuring accessibility and user-friendly processes.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div>
          <h2 class="text-3xl font-bold text-primary mb-6 font-['Playfair_Display']">Complaint Procedure</h2>
          <div class="bg-white rounded-xl p-8 shadow-sm">
            <div class="space-y-6">
              <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h3 class="font-semibold text-red-800 mb-2">How to File a Complaint</h3>
                <p class="text-red-700 text-sm">If you are not satisfied with our service, you may file a complaint through the following channels:</p>
              </div>
              <div class="space-y-4">
                <div class="flex items-center">
                  <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                    <span class="text-sm font-bold text-gray-600">1</span>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-900">Submit Written Complaint</h4>
                    <p class="text-gray-600 text-sm">File a formal written complaint with specific details</p>
                  </div>
                </div>
                <div class="flex items-center">
                  <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                    <span class="text-sm font-bold text-gray-600">2</span>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-900">Investigation Process</h4>
                    <p class="text-gray-600 text-sm">Complaint will be investigated within 7 working days</p>
                  </div>
                </div>
                <div class="flex items-center">
                  <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                    <span class="text-sm font-bold text-gray-600">3</span>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-900">Resolution & Response</h4>
                    <p class="text-gray-600 text-sm">You will receive a formal response within 15 working days</p>
                  </div>
                </div>
              </div>
              <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
                <h4 class="font-semibold text-blue-800 mb-2">Contact for Complaints</h4>
                <p class="text-blue-700 text-sm">Email: complaints@osg.gov.ph</p>
                <p class="text-blue-700 text-sm">Phone: (02) 8818-9001</p>
                <p class="text-blue-700 text-sm">Address: 134 Amorsolo Street, Legaspi Village, Makati City</p>
              </div>
            </div>
          </div>
        </div>
      </div>
  </section>

  <section class="py-16 bg-white">
    <div class="container mx-auto px-4">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-primary mb-4 font-['Playfair_Display']">Download Resources</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">Access downloadable versions of our Citizen's Charter and related forms for your convenience.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white border border-gray-200 rounded-xl p-6 text-center shadow-sm hover:shadow-md transition-shadow">
          <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <div class="w-8 h-8 flex items-center justify-center">
              <i class="ri-file-pdf-line text-red-600 text-2xl"></i>
            </div>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Complete Charter</h3>
          <p class="text-gray-600 text-sm mb-4">Full Citizen's Charter document with all service details</p>
          <div class="text-xs text-gray-500 mb-4">PDF • 2.5 MB • Updated: Dec 2024</div>
          <button class="bg-primary text-white px-6 py-2 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap w-full">
            Download PDF
          </button>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 text-center shadow-sm hover:shadow-md transition-shadow">
          <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <div class="w-8 h-8 flex items-center justify-center">
              <i class="ri-file-text-line text-blue-600 text-2xl"></i>
            </div>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Service Forms</h3>
          <p class="text-gray-600 text-sm mb-4">Application forms and templates for various services</p>
          <div class="text-xs text-gray-500 mb-4">ZIP • 1.8 MB • Updated: Dec 2024</div>
          <button class="bg-primary text-white px-6 py-2 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap w-full">
            Download Forms
          </button>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 text-center shadow-sm hover:shadow-md transition-shadow">
          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <div class="w-8 h-8 flex items-center justify-center">
              <i class="ri-information-line text-green-600 text-2xl"></i>
            </div>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Quick Guide</h3>
          <p class="text-gray-600 text-sm mb-4">Summary guide for accessing OSG services</p>
          <div class="text-xs text-gray-500 mb-4">PDF • 800 KB • Updated: Dec 2024</div>
          <button class="bg-primary text-white px-6 py-2 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap w-full">
            Download Guide
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-primary mb-8 text-center font-['Playfair_Display']">Contact Information</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="bg-white rounded-xl p-6 text-center shadow-sm">
          <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
            <div class="w-6 h-6 flex items-center justify-center">
              <i class="ri-file-text-line text-blue-600"></i>
            </div>
          </div>
          <h3 class="font-semibold text-gray-900 mb-2">Legal Advisory</h3>
          <p class="text-gray-600 text-sm mb-3">For legal opinion requests and advisory services</p>
          <p class="text-primary text-sm font-medium">legal.advisory@osg.gov.ph</p>
          <p class="text-gray-600 text-sm">(02) 8818-9005</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center shadow-sm">
          <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
            <div class="w-6 h-6 flex items-center justify-center">
              <i class="ri-passport-line text-green-600"></i>
            </div>
          </div>
          <h3 class="font-semibold text-gray-900 mb-2">Naturalization</h3>
          <p class="text-gray-600 text-sm mb-3">For citizenship and naturalization applications</p>
          <p class="text-primary text-sm font-medium">naturalization@osg.gov.ph</p>
          <p class="text-gray-600 text-sm">(02) 8818-9003</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center shadow-sm">
          <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
            <div class="w-6 h-6 flex items-center justify-center">
              <i class="ri-information-line text-purple-600"></i>
            </div>
          </div>
          <h3 class="font-semibold text-gray-900 mb-2">Public Information</h3>
          <p class="text-gray-600 text-sm mb-3">For information requests and public records</p>
          <p class="text-primary text-sm font-medium">info@osg.gov.ph</p>
          <p class="text-gray-600 text-sm">(02) 8818-9001</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center shadow-sm">
          <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mx-auto mb-4">
            <div class="w-6 h-6 flex items-center justify-center">
              <i class="ri-feedback-line text-red-600"></i>
            </div>
          </div>
          <h3 class="font-semibold text-gray-900 mb-2">Complaints</h3>
          <p class="text-gray-600 text-sm mb-3">For service complaints and feedback</p>
          <p class="text-primary text-sm font-medium">complaints@osg.gov.ph</p>
          <p class="text-gray-600 text-sm">(02) 8818-9007</p>
        </div>
      </div>
      <div class="mt-12 bg-white rounded-xl p-8 shadow-sm">
        <div class="text-center mb-6">
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Main Office</h3>
          <p class="text-gray-600">Visit us during office hours for in-person assistance</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
          <div>
            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
              <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-map-pin-line text-gray-600"></i>
              </div>
            </div>
            <h4 class="font-semibold text-gray-900 mb-2">Address</h4>
            <p class="text-gray-600 text-sm">134 Amorsolo Street<br>Legaspi Village, Makati City<br>Philippines 1229</p>
          </div>
          <div>
            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
              <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-time-line text-gray-600"></i>
              </div>
            </div>
            <h4 class="font-semibold text-gray-900 mb-2">Office Hours</h4>
            <p class="text-gray-600 text-sm">Monday - Friday<br>8:00 AM - 5:00 PM<br>Lunch Break: 12:00 - 1:00 PM</p>
          </div>
          <div>
            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
              <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-phone-line text-gray-600"></i>
              </div>
            </div>
            <h4 class="font-semibold text-gray-900 mb-2">Hotline</h4>
            <p class="text-gray-600 text-sm">Main: (02) 8818-9001 to 09<br>Fax: (02) 8818-9010<br>Emergency: (02) 8818-9000</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-primary text-white py-16">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center space-x-3 mb-6">
            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center">
              <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-government-line text-primary text-xl"></i>
              </div>
            </div>
            <div>
              <h3 class="font-bold text-lg">OSG</h3>
              <p class="text-sm text-blue-200">Republic of the Philippines</p>
            </div>
          </div>
          <p class="text-blue-200 mb-4">The Office of the Solicitor General serves as the law firm of the Republic of the Philippines.</p>
          <div class="flex space-x-4">
            <a href="#" class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
              <div class="w-4 h-4 flex items-center justify-center">
                <i class="ri-facebook-fill text-sm"></i>
              </div>
            </a>
            <a href="#" class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
              <div class="w-4 h-4 flex items-center justify-center">
                <i class="ri-twitter-fill text-sm"></i>
              </div>
            </a>
            <a href="#" class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
              <div class="w-4 h-4 flex items-center justify-center">
                <i class="ri-youtube-fill text-sm"></i>
              </div>
            </a>
          </div>
        </div>
        <div>
          <h4 class="font-semibold text-lg mb-4">Quick Links</h4>
          <ul class="space-y-2 text-blue-200">
            <li><a href="#" class="hover:text-white transition-colors">About OSG</a></li>
            <li><a href="#" class="hover:text-white transition-colors">Mission & Vision</a></li>
            <li><a href="#" class="hover:text-white transition-colors">Leadership</a></li>
            <li><a href="#" class="hover:text-white transition-colors">History</a></li>
            <li><a href="#" class="hover:text-white transition-colors">Organizational Structure</a></li>
          </ul>
        </div>
        <div>
          <h4 class="font-semibold text-lg mb-4">Services</h4>
          <ul class="space-y-2 text-blue-200">
            <li><a href="#" class="hover:text-white transition-colors">Citizen's Charter</a></li>
            <li><a href="#" class="hover:text-white transition-colors">Naturalization</a></li>
            <li><a href="#" class="hover:text-white transition-colors">Gender & Development</a></li>
            <li><a href="#" class="hover:text-white transition-colors">Procurement</a></li>
            <li><a href="#" class="hover:text-white transition-colors">Open Data</a></li>
          </ul>
        </div>
        <div>
          <h4 class="font-semibold text-lg mb-4">Contact Information</h4>
          <div class="space-y-3 text-blue-200">
            <div class="flex items-start space-x-3">
              <div class="w-5 h-5 flex items-center justify-center mt-0.5">
                <i class="ri-map-pin-line"></i>
              </div>
              <div>
                <p>134 Amorsolo Street</p>
                <p>Legaspi Village, Makati City</p>
                <p>Philippines 1229</p>
              </div>
            </div>
            <div class="flex items-center space-x-3">
              <div class="w-5 h-5 flex items-center justify-center">
                <i class="ri-phone-line"></i>
              </div>
              <p>(02) 8818-9001 to 09</p>
            </div>
            <div class="flex items-center space-x-3">
              <div class="w-5 h-5 flex items-center justify-center">
                <i class="ri-mail-line"></i>
              </div>
              <p>info@osg.gov.ph</p>
            </div>
          </div>
        </div>
      </div>
      <div class="border-t border-blue-700 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
        <p class="text-blue-200 text-sm">© 2024 Office of the Solicitor General. All rights reserved.</p>
        <div class="flex space-x-6 mt-4 md:mt-0">
          <a href="#" class="text-blue-200 hover:text-white transition-colors text-sm">Privacy Policy</a>
          <a href="#" class="text-blue-200 hover:text-white transition-colors text-sm">Terms of Service</a>
          <a href="#" class="text-blue-200 hover:text-white transition-colors text-sm">Accessibility</a>
        </div>
      </div>
    </div>
  </footer>

  <script id="mobile-menu-script">
    document.addEventListener("DOMContentLoaded", function() {
      const mobileMenuButton = document.getElementById("mobile-menu-button");
      const nav = document.getElementById("nav-menu");
      const navItems = document.querySelectorAll(".nav-item");

      mobileMenuButton.addEventListener("click", function() {
        nav.classList.toggle("hidden");
      });

      navItems.forEach((item) => {
        const dropdown = item.querySelector(".nav-dropdown");
        if (dropdown) {
          item.addEventListener("click", function(e) {
            if (window.innerWidth < 1024) {
              e.preventDefault();
              dropdown.classList.toggle("hidden");
            }
          });
        }
      });

      window.addEventListener("resize", function() {
        if (window.innerWidth >= 1024) {
          nav.classList.remove("hidden");
          nav.classList.add("lg:flex");
          document.querySelectorAll(".nav-dropdown").forEach((dropdown) => {
            dropdown.classList.add("hidden");
          });
        } else {
          nav.classList.add("hidden");
        }
      });
    });
  </script>

  <script id="datetime-script">
    function updateDateTime() {
      const now = new Date();
      const options = {
        weekday: "long",
        year: "numeric",
        month: "long",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        timeZone: "Asia/Manila",
      };
      document.getElementById("live-datetime").textContent = now.toLocaleDateString(
        "en-US",
        options,
      );
    }

    document.addEventListener("DOMContentLoaded", function() {
      updateDateTime();
      setInterval(updateDateTime, 1000);
    });
  </script>

  <script id="tab-functionality">
    document.addEventListener("DOMContentLoaded", function() {
      const tabButtons = document.querySelectorAll(".tab-btn");
      const tabContents = document.querySelectorAll(".tab-content");

      tabButtons.forEach((button) => {
        button.addEventListener("click", function() {
          const targetTab = this.getAttribute("data-tab");

          tabButtons.forEach((btn) => {
            btn.classList.remove("active", "bg-primary", "text-white");
            btn.classList.add("bg-gray-100", "text-gray-600", "hover:bg-gray-200");
          });

          this.classList.remove(
            "bg-gray-100",
            "text-gray-600",
            "hover:bg-gray-200",
          );
          this.classList.add("active", "bg-primary", "text-white");

          tabContents.forEach((content) => {
            content.classList.remove("active");
          });

          document.getElementById(targetTab).classList.add("active");
        });
      });

      tabButtons[0].classList.add("bg-primary", "text-white");
      tabButtons.forEach((btn, index) => {
        if (index !== 0) {
          btn.classList.add("bg-gray-100", "text-gray-600", "hover:bg-gray-200");
        }
      });
    });
  </script>

  <script id="expand-functionality">
    document.addEventListener("DOMContentLoaded", function() {
      const expandButtons = document.querySelectorAll(".expand-btn");

      expandButtons.forEach((button) => {
        button.addEventListener("click", function() {
          const targetId = this.getAttribute("data-target");
          const targetContent = document.getElementById(targetId);
          const icon = this.querySelector(".expand-icon");

          if (targetContent.classList.contains("expanded")) {
            targetContent.classList.remove("expanded");
            icon.classList.remove("ri-subtract-line");
            icon.classList.add("ri-add-line");
          } else {
            targetContent.classList.add("expanded");
            icon.classList.remove("ri-add-line");
            icon.classList.add("ri-subtract-line");
          }
        });
      });
    });
  </script>

</body>

</html>