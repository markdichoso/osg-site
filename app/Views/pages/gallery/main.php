<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4 font-['Playfair_Display'] text-primary">Photo Gallery</h1>
            <p class="text-gray-600 max-w-3xl mx-auto text-lg">Explore our comprehensive collection of images showcasing the activities, events, and milestones of the Office of the Solicitor General. Browse through our organized albums to discover the rich history and ongoing work of our institution.</p>
        </div>
        <div class="filter-controls flex flex-wrap items-center justify-between mb-12 bg-gray-50 p-6 rounded-xl">
            <div class="flex flex-wrap gap-3 mb-4 lg:mb-0">
                <button class="filter-btn px-6 py-2 bg-white border border-gray-300 rounded-button font-medium hover:bg-gray-50 transition-colors !rounded-button whitespace-nowrap active" data-filter="all">All Albums</button>
                <button class="filter-btn px-6 py-2 bg-white border border-gray-300 rounded-button font-medium hover:bg-gray-50 transition-colors !rounded-button whitespace-nowrap" data-filter="events">Events</button>
                <button class="filter-btn px-6 py-2 bg-white border border-gray-300 rounded-button font-medium hover:bg-gray-50 transition-colors !rounded-button whitespace-nowrap" data-filter="ceremonies">Ceremonies</button>
                <button class="filter-btn px-6 py-2 bg-white border border-gray-300 rounded-button font-medium hover:bg-gray-50 transition-colors !rounded-button whitespace-nowrap" data-filter="meetings">Meetings</button>
                <button class="filter-btn px-6 py-2 bg-white border border-gray-300 rounded-button font-medium hover:bg-gray-50 transition-colors !rounded-button whitespace-nowrap" data-filter="training">Training</button>
            </div>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <input type="text" id="search-albums" placeholder="Search albums..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
                        <i class="ri-search-line text-gray-400"></i>
                    </div>
                </div>
                <select id="sort-albums" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm pr-8">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="name">Name A-Z</option>
                    <option value="photos">Most Photos</option>
                </select>
            </div>
        </div>
        <div class="album-grid grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-8" id="albums-container">
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="ceremonies" data-date="2024-07-15" data-photos="24" data-title="Oath Taking Ceremony 2024">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=formal%20oath%20taking%20ceremony%20in%20Philippine%20government%20office%20with%20officials%20in%20formal%20attire%20raising%20right%20hands%2C%20Philippine%20flag%20and%20government%20seals%20in%20background%2C%20solemn%20atmosphere%20with%20professional%20lighting%2C%20high%20quality%20photography&width=300&height=240&seq=album1&orientation=landscape" alt="Oath Taking Ceremony" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">24 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Oath Taking Ceremony 2024</h3>
                    <p class="text-gray-600 text-sm mb-3">New appointees take their oath of office in a formal ceremony at OSG headquarters.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>July 15, 2024</span>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">Ceremonies</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="events" data-date="2024-07-08" data-photos="36" data-title="Legal Excellence Awards Night">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=elegant%20awards%20ceremony%20in%20luxurious%20hotel%20ballroom%20with%20Filipino%20lawyers%20in%20formal%20evening%20wear%2C%20stage%20with%20podium%20and%20awards%20display%2C%20warm%20golden%20lighting%20and%20professional%20atmosphere%2C%20high%20quality%20event%20photography&width=300&height=240&seq=album2&orientation=landscape" alt="Awards Night" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">36 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Legal Excellence Awards Night</h3>
                    <p class="text-gray-600 text-sm mb-3">Annual recognition ceremony celebrating outstanding achievements in legal service.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>July 8, 2024</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Events</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="meetings" data-date="2024-06-28" data-photos="18" data-title="International Legal Summit">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=professional%20international%20conference%20with%20diverse%20group%20of%20lawyers%20and%20diplomats%20in%20modern%20conference%20center%2C%20flags%20of%20different%20countries%20including%20Philippines%2C%20formal%20meeting%20setup%20with%20name%20plates%2C%20high%20quality%20photography&width=300&height=240&seq=album3&orientation=landscape" alt="International Summit" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">18 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">International Legal Summit</h3>
                    <p class="text-gray-600 text-sm mb-3">High-level discussions on international law and cooperation agreements.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>June 28, 2024</span>
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">Meetings</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="training" data-date="2024-06-15" data-photos="42" data-title="Advanced Legal Training Program">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=professional%20legal%20training%20session%20in%20modern%20classroom%20with%20Filipino%20lawyers%20attending%20seminar%2C%20instructor%20at%20whiteboard%20with%20legal%20concepts%2C%20participants%20taking%20notes%2C%20contemporary%20educational%20setting%2C%20high%20quality%20photography&width=300&height=240&seq=album4&orientation=landscape" alt="Training Program" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">42 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Advanced Legal Training Program</h3>
                    <p class="text-gray-600 text-sm mb-3">Comprehensive training sessions for OSG lawyers on emerging legal trends.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>June 15, 2024</span>
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Training</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="events" data-date="2024-06-01" data-photos="28" data-title="Independence Day Celebration">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=Philippine%20Independence%20Day%20celebration%20at%20government%20building%20with%20flag%20raising%20ceremony%2C%20officials%20in%20formal%20barong%20tagalog%20and%20traditional%20Filipino%20attire%2C%20patriotic%20decorations%20and%20Philippine%20flags%2C%20solemn%20ceremonial%20atmosphere%2C%20high%20quality%20photography&width=300&height=240&seq=album5&orientation=landscape" alt="Independence Day" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">28 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Independence Day Celebration</h3>
                    <p class="text-gray-600 text-sm mb-3">Commemorating Philippine independence with flag ceremony and cultural activities.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>June 1, 2024</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Events</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="ceremonies" data-date="2024-05-30" data-title="Solicitor General Appointment">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=formal%20appointment%20ceremony%20of%20Filipino%20female%20government%20official%20in%20Malacanang%20Palace%20setting%2C%20official%20signing%20documents%20with%20Philippine%20President%2C%20formal%20government%20ceremony%20with%20flags%20and%20official%20seals%2C%20historic%20moment%20photography&width=300&height=240&seq=album6&orientation=landscape" alt="SG Appointment" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">15 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Solicitor General Appointment</h3>
                    <p class="text-gray-600 text-sm mb-3">Historic appointment of Darlene Marie B. Berberabe as Solicitor General.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>May 30, 2024</span>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">Ceremonies</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="meetings" data-date="2024-05-15" data-photos="22" data-title="Supreme Court Oral Arguments">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=formal%20Supreme%20Court%20session%20with%20Filipino%20lawyers%20presenting%20oral%20arguments%2C%20majestic%20courtroom%20with%20wooden%20panels%20and%20judicial%20bench%2C%20lawyers%20in%20formal%20robes%20addressing%20justices%2C%20solemn%20legal%20proceedings%2C%20high%20quality%20photography&width=300&height=240&seq=album7&orientation=landscape" alt="Supreme Court" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">22 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Supreme Court Oral Arguments</h3>
                    <p class="text-gray-600 text-sm mb-3">OSG lawyers presenting crucial arguments before the Supreme Court.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>May 15, 2024</span>
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">Meetings</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="training" data-date="2024-04-20" data-photos="31" data-title="Digital Transformation Workshop">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=modern%20digital%20technology%20workshop%20in%20contemporary%20training%20facility%20with%20Filipino%20government%20employees%20using%20laptops%20and%20tablets%2C%20instructor%20demonstrating%20digital%20systems%20on%20large%20screens%2C%20high%20tech%20learning%20environment%2C%20professional%20photography&width=300&height=240&seq=album8&orientation=landscape" alt="Digital Workshop" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">31 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Digital Transformation Workshop</h3>
                    <p class="text-gray-600 text-sm mb-3">Technology training sessions for modernizing legal processes and services.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>April 20, 2024</span>
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Training</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="events" data-date="2024-04-05" data-photos="26" data-title="Law Day Commemoration">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=Law%20Day%20celebration%20event%20in%20Philippine%20government%20building%20with%20legal%20professionals%20and%20law%20students%2C%20ceremonial%20setup%20with%20scales%20of%20justice%20symbol%20and%20legal%20banners%2C%20formal%20gathering%20promoting%20rule%20of%20law%2C%20high%20quality%20photography&width=300&height=240&seq=album9&orientation=landscape" alt="Law Day" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">26 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Law Day Commemoration</h3>
                    <p class="text-gray-600 text-sm mb-3">Annual celebration highlighting the importance of law and justice in society.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>April 5, 2024</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Events</span>
                    </div>
                </div>
            </div>
            <div class="album-card bg-white rounded-xl shadow-sm overflow-hidden" data-category="meetings" data-date="2024-03-18" data-photos="19" data-title="Cabinet Meeting Participation">
                <div class="relative overflow-hidden">
                    <img src="https://readdy.ai/api/search-image?query=formal%20Philippine%20Cabinet%20meeting%20in%20Malacanang%20Palace%20with%20government%20officials%20around%20large%20conference%20table%2C%20official%20government%20setting%20with%20Philippine%20flag%20and%20presidential%20seal%2C%20high%20level%20government%20discussion%2C%20professional%20photography&width=300&height=240&seq=album10&orientation=landscape" alt="Cabinet Meeting" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">19 photos</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Cabinet Meeting Participation</h3>
                    <p class="text-gray-600 text-sm mb-3">Solicitor General participating in high-level government policy discussions.</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>March 18, 2024</span>
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">Meetings</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="album-modal" id="album-modal">
    <div class="album-modal-content">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div>
                <h2 class="text-2xl font-bold" id="modal-album-title">Album Title</h2>
                <p class="text-gray-600" id="modal-album-info">Date • Photos</p>
            </div>
            <button id="close-album-modal" class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 transition-colors">
                <i class="ri-close-line text-2xl"></i>
            </button>
        </div>
        <div class="p-6 max-h-[70vh] overflow-y-auto">
            <div class="photo-grid grid grid-cols-2 md:grid-cols-4 gap-4" id="modal-photos-container">
            </div>
        </div>
    </div>
</div>
<div class="zoom-overlay" id="zoom-overlay">
    <button id="close-zoom" class="absolute top-6 right-6 w-12 h-12 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-full flex items-center justify-center transition-all z-10">
        <i class="ri-close-line text-2xl"></i>
    </button>
    <button id="prev-photo" class="absolute left-6 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-full flex items-center justify-center transition-all">
        <i class="ri-arrow-left-line text-xl"></i>
    </button>
    <button id="next-photo" class="absolute right-6 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-full flex items-center justify-center transition-all">
        <i class="ri-arrow-right-line text-xl"></i>
    </button>
    <img id="zoom-image" class="zoom-image" src="" alt="">
    <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 bg-black bg-opacity-70 text-white px-4 py-2 rounded-lg">
        <span id="photo-counter">1 / 24</span>
    </div>
</div>