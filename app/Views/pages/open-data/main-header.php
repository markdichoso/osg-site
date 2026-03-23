<section class="relative h-[500px] overflow-hidden" style="background-image: url('https://readdy.ai/api/search-image?query=modern%20digital%20data%20visualization%20with%20Philippine%20government%20building%20in%20background%2C%20transparent%20overlay%20of%20charts%20graphs%20and%20digital%20information%20flowing%2C%20professional%20blue%20and%20white%20color%20scheme%20representing%20transparency%20and%20open%20government%2C%20high%20quality%20photography%20with%20technology%20elements&width=1920&height=500&seq=opendatahero1&orientation=landscape'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-r from-primary/90 via-primary/70 to-transparent"></div>
    <div class="relative h-full flex items-center">
        <div class="container mx-auto px-4 text-white w-full">
            <div class="max-w-3xl">
                <h1 class="text-5xl font-bold mb-6 font-['Playfair_Display']">Open Data Portal</h1>
                <p class="text-xl mb-8 leading-relaxed">Promoting transparent, participatory, inclusive, and accountable governance through accessible government data. Exercise your constitutional right to information and contribute to building a more transparent Philippines.</p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <button class="bg-secondary text-white px-8 py-3 rounded-button font-medium hover:bg-yellow-500 transition-colors !rounded-button whitespace-nowrap">
                        Explore Datasets
                    </button>
                    <button class="border-2 border-white text-white px-8 py-3 rounded-button font-medium hover:bg-white hover:text-primary transition-colors !rounded-button whitespace-nowrap">
                        Request Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4 font-['Playfair_Display']">Data Categories</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Access comprehensive government data organized by category to support research, policy-making, and civic engagement.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="card-hover bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <i class="ri-money-dollar-circle-line text-primary text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-xl font-semibold mb-4 font-['Playfair_Display']">Financial Transparency</h3>
                <p class="text-gray-600 mb-6">Budget allocations, expenditures, procurement records, and financial reports ensuring fiscal accountability.</p>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500">Available Datasets</span>
                    <span class="text-primary font-semibold">247</span>
                </div>
                <button class="w-full bg-primary text-white py-3 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                    View Financial Data
                </button>
            </div>
            <div class="card-hover bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <i class="ri-file-text-line text-green-600 text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-xl font-semibold mb-4 font-['Playfair_Display']">Legal Documents</h3>
                <p class="text-gray-600 mb-6">Court decisions, legal opinions, case records, and official legal documents from OSG proceedings.</p>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500">Available Datasets</span>
                    <span class="text-primary font-semibold">1,842</span>
                </div>
                <button class="w-full bg-primary text-white py-3 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                    View Legal Data
                </button>
            </div>
            <div class="card-hover bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <i class="ri-folder-line text-purple-600 text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-xl font-semibold mb-4 font-['Playfair_Display']">Administrative Records</h3>
                <p class="text-gray-600 mb-6">Organizational charts, personnel records, policies, procedures, and administrative decisions.</p>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500">Available Datasets</span>
                    <span class="text-primary font-semibold">593</span>
                </div>
                <button class="w-full bg-primary text-white py-3 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                    View Admin Data
                </button>
            </div>
        </div>
    </div>
</section>







<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-xl shadow-sm p-8">
            <h2 class="text-2xl font-bold mb-8 font-['Playfair_Display']">Search and Filter Datasets</h2>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Datasets</label>
                    <div class="relative">
                        <input type="text" id="dataset-search" placeholder="Search by title, description, or keywords..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 flex items-center justify-center">
                            <i class="ri-search-line text-gray-400"></i>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                    <div class="relative">
                        <input type="date" id="date-filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">File Format</label>
                    <div class="relative">
                        <button id="format-dropdown-btn" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm text-left flex items-center justify-between">
                            <span id="selected-format">All Formats</span>
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-arrow-down-s-line text-gray-400"></i>
                            </div>
                        </button>
                        <div id="format-dropdown" class="hidden absolute z-10 mt-1 w-full bg-white rounded-lg shadow-lg border border-gray-100">
                            <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50" data-format="all">All Formats</button>
                            <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50" data-format="csv">CSV</button>
                            <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50" data-format="pdf">PDF</button>
                            <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50" data-format="json">JSON</button>
                            <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50" data-format="xlsx">XLSX</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-primary hover:text-white active" data-category="all">All Categories</button>
                <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-primary hover:text-white" data-category="financial">Financial</button>
                <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-primary hover:text-white" data-category="legal">Legal</button>
                <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-primary hover:text-white" data-category="administrative">Administrative</button>
                <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-primary hover:text-white" data-category="recent">Recent</button>
            </div>
        </div>
    </div>
</section>







<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold font-['Playfair_Display']">Featured Datasets</h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">Sort by:</span>
                <div class="relative">
                    <button id="sort-button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:border-primary transition-colors flex items-center space-x-2">
                        <span id="sort-selected">Most Recent</span>
                        <div class="w-4 h-4 flex items-center justify-center">
                            <i class="ri-arrow-down-s-line"></i>
                        </div>
                    </button>
                    <div id="sort-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-2 z-10">
                        <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 text-gray-700" data-value="recent">Most Recent</button>
                        <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 text-gray-700" data-value="downloads">Most Downloaded</button>
                        <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 text-gray-700" data-value="alphabetical">Alphabetical</button>
                        <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 text-gray-700" data-value="size">File Size</button>
                        <button class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 text-gray-700" data-value="category">Category</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="dataset-card bg-white rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex space-x-2">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">Financial</span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">CSV</span>
                    </div>
                    <div class="w-6 h-6 flex items-center justify-center text-gray-400">
                        <i class="ri-download-line"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Annual Budget Allocation 2024</h3>
                <p class="text-gray-600 text-sm mb-4">Comprehensive breakdown of OSG budget allocation across departments and programs for fiscal year 2024.</p>
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span>Updated: Dec 15, 2024</span>
                    <span>Size: 2.3 MB</span>
                </div>
                <div class="flex space-x-2">
                    <button class="flex-1 bg-primary text-white py-2 px-4 rounded-button text-sm font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                        Download
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-button text-sm font-medium hover:border-primary transition-colors !rounded-button">
                        Preview
                    </button>
                </div>
            </div>
            <div class="dataset-card bg-white rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex space-x-2">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Legal</span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">PDF</span>
                    </div>
                    <div class="w-6 h-6 flex items-center justify-center text-gray-400">
                        <i class="ri-download-line"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Supreme Court Decisions Database</h3>
                <p class="text-gray-600 text-sm mb-4">Collection of Supreme Court decisions where OSG represented the government, including case summaries and outcomes.</p>
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span>Updated: Dec 12, 2024</span>
                    <span>Size: 45.7 MB</span>
                </div>
                <div class="flex space-x-2">
                    <button class="flex-1 bg-primary text-white py-2 px-4 rounded-button text-sm font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                        Download
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-button text-sm font-medium hover:border-primary transition-colors !rounded-button">
                        Preview
                    </button>
                </div>
            </div>
            <div class="dataset-card bg-white rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex space-x-2">
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-medium rounded-full">Admin</span>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">JSON</span>
                    </div>
                    <div class="w-6 h-6 flex items-center justify-center text-gray-400">
                        <i class="ri-download-line"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Organizational Structure Data</h3>
                <p class="text-gray-600 text-sm mb-4">Complete organizational chart, department hierarchies, and personnel distribution across OSG divisions.</p>
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span>Updated: Dec 10, 2024</span>
                    <span>Size: 856 KB</span>
                </div>
                <div class="flex space-x-2">
                    <button class="flex-1 bg-primary text-white py-2 px-4 rounded-button text-sm font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                        Download
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-button text-sm font-medium hover:border-primary transition-colors !rounded-button">
                        Preview
                    </button>
                </div>
            </div>
            <div class="dataset-card bg-white rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex space-x-2">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">Financial</span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">XLSX</span>
                    </div>
                    <div class="w-6 h-6 flex items-center justify-center text-gray-400">
                        <i class="ri-download-line"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Procurement Records 2024</h3>
                <p class="text-gray-600 text-sm mb-4">Detailed procurement activities, vendor information, contract awards, and bidding processes for transparency.</p>
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span>Updated: Dec 8, 2024</span>
                    <span>Size: 12.4 MB</span>
                </div>
                <div class="flex space-x-2">
                    <button class="flex-1 bg-primary text-white py-2 px-4 rounded-button text-sm font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                        Download
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-button text-sm font-medium hover:border-primary transition-colors !rounded-button">
                        Preview
                    </button>
                </div>
            </div>
            <div class="dataset-card bg-white rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex space-x-2">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Legal</span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">PDF</span>
                    </div>
                    <div class="w-6 h-6 flex items-center justify-center text-gray-400">
                        <i class="ri-download-line"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Naturalization Committee Reports</h3>
                <p class="text-gray-600 text-sm mb-4">Annual reports and statistical data from the Special Committee on Naturalization proceedings and decisions.</p>
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span>Updated: Dec 5, 2024</span>
                    <span>Size: 8.9 MB</span>
                </div>
                <div class="flex space-x-2">
                    <button class="flex-1 bg-primary text-white py-2 px-4 rounded-button text-sm font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                        Download
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-button text-sm font-medium hover:border-primary transition-colors !rounded-button">
                        Preview
                    </button>
                </div>
            </div>
            <div class="dataset-card bg-white rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex space-x-2">
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-medium rounded-full">Admin</span>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">CSV</span>
                    </div>
                    <div class="w-6 h-6 flex items-center justify-center text-gray-400">
                        <i class="ri-download-line"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Gender & Development Programs</h3>
                <p class="text-gray-600 text-sm mb-4">GAD focal point activities, gender mainstreaming initiatives, and women empowerment program data.</p>
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span>Updated: Dec 3, 2024</span>
                    <span>Size: 1.7 MB</span>
                </div>
                <div class="flex space-x-2">
                    <button class="flex-1 bg-primary text-white py-2 px-4 rounded-button text-sm font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                        Download
                    </button>
                    <button class="px-4 py-2 border border-gray-300 rounded-button text-sm font-medium hover:border-primary transition-colors !rounded-button">
                        Preview
                    </button>
                </div>
            </div>
        </div>
        <div class="text-center mt-8">
            <button id="load-more-btn" class="bg-primary text-white px-8 py-3 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap flex items-center justify-center gap-2">
                <span>Load More Datasets</span>
            </button>
        </div>
    </div>
</section>







<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div>
                <h2 class="text-3xl font-bold mb-8 font-['Playfair_Display']">Request Specific Data</h2>
                <div class="bg-white rounded-xl shadow-sm p-8">
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm" placeholder="Enter your full name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm" placeholder="your.email@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Organization (Optional)</label>
                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm" placeholder="Your organization or institution">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Data Description</label>
                            <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm" placeholder="Describe the specific data you need..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Purpose of Request</label>
                            <textarea rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm" placeholder="Explain how you plan to use this data..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Format</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                                    <span class="text-sm">CSV</span>
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                                    <span class="text-sm">PDF</span>
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                                    <span class="text-sm">JSON</span>
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                                    <span class="text-sm">XLSX</span>
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-3 rounded-button font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                            Submit Request
                        </button>
                    </form>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-bold mb-8 font-['Playfair_Display']">Download Statistics</h2>
                <div class="bg-white rounded-xl shadow-sm p-8 mb-8">
                    <div id="stats-chart" style="height: 300px;"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-6 rounded-xl shadow-sm text-center">
                        <div class="text-3xl font-bold text-primary mb-2">2,682</div>
                        <p class="text-gray-600 text-sm">Total Datasets</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm text-center">
                        <div class="text-3xl font-bold text-primary mb-2">45,231</div>
                        <p class="text-gray-600 text-sm">Total Downloads</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm text-center">
                        <div class="text-3xl font-bold text-primary mb-2">8,947</div>
                        <p class="text-gray-600 text-sm">Active Users</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm text-center">
                        <div class="text-3xl font-bold text-primary mb-2">127</div>
                        <p class="text-gray-600 text-sm">This Month</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>







<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4 font-['Playfair_Display']">Data Policies & Guidelines</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Understanding your rights and responsibilities when accessing government data through our Open Data initiative.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <i class="ri-shield-check-line text-primary"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Data Privacy</h3>
                <p class="text-gray-600 text-sm">All personal and sensitive information is protected according to the Data Privacy Act of 2012.</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <i class="ri-creative-commons-line text-green-600"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Usage Rights</h3>
                <p class="text-gray-600 text-sm">Most datasets are available under Creative Commons license for public use and research.</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <i class="ri-refresh-line text-yellow-600"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Data Updates</h3>
                <p class="text-gray-600 text-sm">Datasets are regularly updated to ensure accuracy and relevance of information.</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <div class="w-6 h-6 flex items-center justify-center">
                        <i class="ri-customer-service-line text-purple-600"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3">Support</h3>
                <p class="text-gray-600 text-sm">Technical support and assistance available for data access and interpretation.</p>
            </div>
        </div>
        <div class="mt-12 bg-blue-50 rounded-xl p-8">
            <div class="text-center">
                <h3 class="text-xl font-semibold mb-4">Need Help with Data Access?</h3>
                <p class="text-gray-600 mb-6">Our data team is available to assist with your information needs and technical questions.</p>
                <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-mail-line text-white text-sm"></i>
                            </div>
                        </div>
                        <span class="text-gray-700">opendata@osg.gov.ph</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-phone-line text-white text-sm"></i>
                            </div>
                        </div>
                        <span class="text-gray-700">(02) 8818-9001 ext. 205</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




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
<script id="search-filter-script">
    document.addEventListener("DOMContentLoaded", function() {
        const filterButtons = document.querySelectorAll(".filter-btn");
        const datasetContainer = document.querySelector(
            ".grid.grid-cols-1.md\\:grid-cols-2.lg\\:grid-cols-3.gap-6",
        );
        const searchInput = document.getElementById("dataset-search");
        const dateFilter = document.getElementById("date-filter");
        const formatDropdownBtn = document.getElementById("format-dropdown-btn");
        const formatDropdown = document.getElementById("format-dropdown");
        const selectedFormat = document.getElementById("selected-format");

        let currentFilters = {
            search: "",
            date: "",
            format: "all",
            category: "all",
        };

        function getDatasetCards() {
            return Array.from(datasetContainer.querySelectorAll(".dataset-card"));
        }

        function filterDatasets() {
            const cards = getDatasetCards();
            cards.forEach((card) => {
                const title = card.querySelector("h3").textContent.toLowerCase();
                const description = card.querySelector("p").textContent.toLowerCase();
                const category = card
                    .querySelector(".rounded-full")
                    .textContent.toLowerCase();
                const format = card.querySelectorAll(".rounded-full")[1].textContent;
                const date = new Date(
                    card.querySelector(".text-gray-500").textContent.split("Updated: ")[1],
                );

                const matchesSearch = !currentFilters.search ||
                    title.includes(currentFilters.search.toLowerCase()) ||
                    description.includes(currentFilters.search.toLowerCase());

                const matchesDate = !currentFilters.date ||
                    date.toISOString().split("T")[0] === currentFilters.date;

                const matchesFormat =
                    currentFilters.format === "all" ||
                    format.toLowerCase() === currentFilters.format.toLowerCase();

                const matchesCategory =
                    currentFilters.category === "all" ||
                    category === currentFilters.category.toLowerCase();

                if (matchesSearch && matchesDate && matchesFormat && matchesCategory) {
                    card.classList.remove("hidden");
                } else {
                    card.classList.add("hidden");
                }
            });

            // Update UI to show no results message if needed
            const visibleCards = getDatasetCards().filter(
                (card) => !card.classList.contains("hidden"),
            );
            const noResultsMessage = document.getElementById("no-results-message");
            if (visibleCards.length === 0) {
                if (!noResultsMessage) {
                    const message = document.createElement("div");
                    message.id = "no-results-message";
                    message.className = "text-center py-8 text-gray-500";
                    message.innerHTML = "No datasets match your search criteria";
                    datasetContainer.appendChild(message);
                }
            } else if (noResultsMessage) {
                noResultsMessage.remove();
            }
        }

        // Search Input Handler
        searchInput.addEventListener(
            "input",
            debounce(function(e) {
                currentFilters.search = e.target.value;
                filterDatasets();
            }, 300),
        );

        // Date Filter Handler
        dateFilter.addEventListener("change", function(e) {
            currentFilters.date = e.target.value;
            filterDatasets();
        });

        // Category Filter Handlers
        filterButtons.forEach((button) => {
            button.addEventListener("click", function() {
                filterButtons.forEach((btn) => btn.classList.remove("active"));
                this.classList.add("active");
                currentFilters.category = this.getAttribute("data-category");
                filterDatasets();
            });
        });

        // Format Dropdown Handlers
        formatDropdownBtn.addEventListener("click", function() {
            formatDropdown.classList.toggle("hidden");
        });

        formatDropdown.addEventListener("click", function(e) {
            if (e.target.tagName === "BUTTON") {
                const format = e.target.getAttribute("data-format");
                selectedFormat.textContent = e.target.textContent;
                currentFilters.format = format;
                formatDropdown.classList.add("hidden");
                filterDatasets();
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener("click", function(e) {
            if (
                !formatDropdownBtn.contains(e.target) &&
                !formatDropdown.contains(e.target)
            ) {
                formatDropdown.classList.add("hidden");
            }
        });

        // Debounce function for search input
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Initialize filters
        filterDatasets();
    });
</script>
<script id="load-more-script">
    document.addEventListener("DOMContentLoaded", function() {
        const loadMoreBtn = document.getElementById("load-more-btn");
        const datasetContainer = document.querySelector(
            ".grid.grid-cols-1.md\\:grid-cols-2.lg\\:grid-cols-3.gap-6",
        );
        let page = 1;
        const itemsPerPage = 6;
        const totalItems = 24;

        function createDatasetCard(data) {
            const card = document.createElement("div");
            card.className = "dataset-card bg-white rounded-xl p-6";
            card.innerHTML = `
<div class="flex items-start justify-between mb-4">
<div class="flex space-x-2">
<span class="px-2 py-1 bg-${data.categoryColor}-100 text-${data.categoryColor}-800 text-xs font-medium rounded-full">${data.category}</span>
<span class="px-2 py-1 bg-${data.formatColor}-100 text-${data.formatColor}-800 text-xs font-medium rounded-full">${data.format}</span>
</div>
<div class="w-6 h-6 flex items-center justify-center text-gray-400">
<i class="ri-download-line"></i>
</div>
</div>
<h3 class="text-lg font-semibold mb-3">${data.title}</h3>
<p class="text-gray-600 text-sm mb-4">${data.description}</p>
<div class="flex items-center justify-between text-sm text-gray-500 mb-4">
<span>Updated: ${data.updateDate}</span>
<span>Size: ${data.size}</span>
</div>
<div class="flex space-x-2">
<button class="flex-1 bg-primary text-white py-2 px-4 rounded-button text-sm font-medium hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">Download</button>
<button class="px-4 py-2 border border-gray-300 rounded-button text-sm font-medium hover:border-primary transition-colors !rounded-button">Preview</button>
</div>
`;
            return card;
        }
        const mockData = [{
                category: "Financial",
                categoryColor: "blue",
                format: "CSV",
                formatColor: "green",
                title: "Financial Performance Indicators 2024",
                description: "Key performance indicators and financial metrics for government operations and programs.",
                updateDate: "Dec 1, 2024",
                size: "3.2 MB",
            },
            {
                category: "Legal",
                categoryColor: "green",
                format: "PDF",
                formatColor: "blue",
                title: "Case Resolution Statistics",
                description: "Comprehensive analysis of case resolutions and legal proceedings outcomes.",
                updateDate: "Nov 28, 2024",
                size: "5.7 MB",
            },
            {
                category: "Admin",
                categoryColor: "purple",
                format: "JSON",
                formatColor: "yellow",
                title: "Employee Training Records",
                description: "Detailed records of employee training programs and professional development.",
                updateDate: "Nov 25, 2024",
                size: "1.8 MB",
            },
        ];
        loadMoreBtn.addEventListener("click", async function() {
            const btnText = loadMoreBtn.querySelector("span");
            const currentText = btnText.textContent;
            btnText.innerHTML = `
<div class="flex items-center gap-2">
<i class="ri-loader-4-line animate-spin"></i>
Loading...
</div>
`;
            loadMoreBtn.disabled = true;
            try {
                await new Promise((resolve) => setTimeout(resolve, 1000));
                mockData.forEach((data) => {
                    const card = createDatasetCard(data);
                    datasetContainer.appendChild(card);
                });
                page++;
                if (page * itemsPerPage >= totalItems) {
                    loadMoreBtn.style.display = "none";
                } else {
                    btnText.textContent = currentText;
                    loadMoreBtn.disabled = false;
                }
            } catch (error) {
                console.error("Error loading more datasets:", error);
                btnText.textContent = "Error loading datasets";
                setTimeout(() => {
                    btnText.textContent = currentText;
                    loadMoreBtn.disabled = false;
                }, 2000);
            }
        });
    });
</script>
<script id="chart-script">
    document.addEventListener("DOMContentLoaded", function() {
        const chartDom = document.getElementById("stats-chart");
        const myChart = echarts.init(chartDom);
        const option = {
            animation: false,
            grid: {
                top: 20,
                right: 20,
                bottom: 40,
                left: 60,
            },
            xAxis: {
                type: "category",
                data: [
                    "Jan",
                    "Feb",
                    "Mar",
                    "Apr",
                    "May",
                    "Jun",
                    "Jul",
                    "Aug",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dec",
                ],
                axisLine: {
                    lineStyle: {
                        color: "#e5e7eb",
                    },
                },
                axisTick: {
                    show: false,
                },
                axisLabel: {
                    color: "#6b7280",
                },
            },
            yAxis: {
                type: "value",
                axisLine: {
                    show: false,
                },
                axisTick: {
                    show: false,
                },
                axisLabel: {
                    color: "#6b7280",
                },
                splitLine: {
                    lineStyle: {
                        color: "#f3f4f6",
                    },
                },
            },
            series: [{
                    name: "Downloads",
                    type: "line",
                    smooth: true,
                    data: [
                        1200, 1350, 1580, 1420, 1650, 1780, 1920, 2100, 2350, 2180, 2420,
                        2650,
                    ],
                    lineStyle: {
                        color: "rgba(87, 181, 231, 1)",
                        width: 3,
                    },
                    itemStyle: {
                        color: "rgba(87, 181, 231, 1)",
                    },
                    areaStyle: {
                        color: {
                            type: "linear",
                            x: 0,
                            y: 0,
                            x2: 0,
                            y2: 1,
                            colorStops: [{
                                    offset: 0,
                                    color: "rgba(87, 181, 231, 0.3)",
                                },
                                {
                                    offset: 1,
                                    color: "rgba(87, 181, 231, 0.05)",
                                },
                            ],
                        },
                    },
                    showSymbol: false,
                },
                {
                    name: "New Datasets",
                    type: "line",
                    smooth: true,
                    data: [45, 52, 38, 67, 43, 58, 72, 65, 48, 55, 62, 71],
                    lineStyle: {
                        color: "rgba(141, 211, 199, 1)",
                        width: 3,
                    },
                    itemStyle: {
                        color: "rgba(141, 211, 199, 1)",
                    },
                    areaStyle: {
                        color: {
                            type: "linear",
                            x: 0,
                            y: 0,
                            x2: 0,
                            y2: 1,
                            colorStops: [{
                                    offset: 0,
                                    color: "rgba(141, 211, 199, 0.3)",
                                },
                                {
                                    offset: 1,
                                    color: "rgba(141, 211, 199, 0.05)",
                                },
                            ],
                        },
                    },
                    showSymbol: false,
                },
            ],
            tooltip: {
                trigger: "axis",
                backgroundColor: "rgba(255, 255, 255, 0.95)",
                borderColor: "#e5e7eb",
                borderWidth: 1,
                textStyle: {
                    color: "#1f2937",
                },
            },
            legend: {
                data: ["Downloads", "New Datasets"],
                bottom: 0,
                textStyle: {
                    color: "#6b7280",
                },
            },
        };
        myChart.setOption(option);
        window.addEventListener("resize", function() {
            myChart.resize();
        });
    });
</script>