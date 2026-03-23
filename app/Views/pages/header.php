<!-- Header -->
<header class="bg-white shadow-lg sticky top-0 z-50">
    <div class="bg-nav-top text-white py-2">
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
                    <img src="<?php echo base_url();?>images/logo/OSG-LOGO-2022.png" alt="OSG Logo" class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-primary font-['Outfit']">Office of the Solicitor General</h1>
                    <p class="text-gray-600 text-sm">Republic of the Philippines</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <!-- <div class="relative">
                    <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
                        <i class="ri-search-line text-gray-400"></i>
                    </div>
                </div>
                <button class="bg-secondary text-white px-6 py-2 rounded-button font-medium hover:bg-yellow-500 transition-colors !rounded-button whitespace-nowrap">
                    Quick Access
                </button> -->
            </div>
        </div>
    </div>








    <!-- Navigation -->
    <nav class="bg-nav-main text-white">
        <div class="container max-w-8xl mx-auto px-4 flex flex-col">
            <div class="relative">
                <button id="mobile-menu-button" class="lg:hidden w-10 h-10 flex items-center justify-center text-white">
                    <i class="ri-menu-line text-2xl"></i>
                </button>
                <ul class="hidden lg:flex space-x-8" id="nav-menu">
                    <li class="nav-item relative">
                        <a href="home" class="block py-4 hover:text-secondary transition-colors">Home</a>
                    </li>
                    <li class="nav-item relative">
                        <a href="#" class="block py-4 hover:text-secondary transition-colors flex items-center">
                            About OSG
                            <div class="w-4 h-4 ml-1 flex items-center justify-center">
                                <i class="ri-arrow-down-s-line"></i>
                            </div>
                        </a>
                        <div class="nav-dropdown absolute top-full left-0 bg-white text-gray-800 shadow-lg rounded-lg py-2 w-64">
                            <a href="?page=mission-vision" data-readdy="true" class="block px-4 py-2 hover:bg-gray-100">Mission & Vision</a>

                            <a href="?page=history" data-readdy="true" class="block px-4 py-2 hover:bg-gray-100">History</a>

                            <a href="?page=office-directory" class="block px-4 py-2 hover:bg-gray-100">Office Directory</a>

                            <a href="?page=scn" class="block px-4 py-2 hover:bg-gray-100">Special Committee on Naturalization</a>

                            <a href="?page=gad" class="block px-4 py-2 hover:bg-gray-100">GAD Focal Point System</a>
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
                            <a href="?page=solgen" data-readdy="true" class="block px-4 py-2 hover:bg-gray-100">Current Solicitor General</a>

                            <a href="?page=previous-solgen" class="block px-4 py-2 hover:bg-gray-100">Previous Solicitors General</a>

                            <a href="?page=division-heads" class="block px-4 py-2 hover:bg-gray-100">Legal and Service Heads</a>
                        </div>
                    </li>
                    <!-- <li class="nav-item relative">
                        <a href="#" class="block py-4 hover:text-secondary transition-colors flex items-center">
                            Services
                            <div class="w-4 h-4 ml-1 flex items-center justify-center">
                                <i class="ri-arrow-down-s-line"></i>
                            </div>
                        </a>
                        <div class="nav-dropdown absolute top-full left-0 bg-white text-gray-800 shadow-lg rounded-lg py-2 w-64">
                        </div>
                    </li> -->
                    <li class="nav-item relative">
                        <a href="#" class="block py-4 hover:text-secondary transition-colors flex items-center">
                            Transparency
                            <div class="w-4 h-4 ml-1 flex items-center justify-center">
                                <i class="ri-arrow-down-s-line"></i>
                            </div>
                        </a>
                        <div class="nav-dropdown absolute top-full left-0 bg-white text-gray-800 shadow-lg rounded-lg py-2 w-64">
                            <a href="?page=procurement" class="block px-4 py-2 hover:bg-gray-100">Procurement</a>
                            <a href="?page=citizen-charter" class="block px-4 py-2 hover:bg-gray-100">Citizen's Charter</a>
                            <a href="?page=transparency-seal" class="block px-4 py-2 hover:bg-gray-100">Transparency Seal</a>
                            <a href="?page=open-data" class="block px-4 py-2 hover:bg-gray-100">Open Data</a>
                        </div>
                    </li>
                    <li class="nav-item relative">
                        <a href="?page=gallery" class="block py-4 hover:text-secondary transition-colors">Gallery</a>
                    </li>
                    <li class="nav-item relative">
                        <a href="?page=contact" class="block py-4 hover:text-secondary transition-colors">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>