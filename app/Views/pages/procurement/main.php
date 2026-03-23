<section class="py-8 bg-white border-b">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-4xl font-bold text-primary mb-2 font-['Outfit']">Procurement</h1>
                <p class="text-gray-600">Transparency in government procurement processes and public bidding information</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative">
                    <select id="year-selector" class="appearance-none bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="2025">2025</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                        <option value="2021">2021</option>
                    </select>
                    <div class="absolute right-2 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none">
                        <i class="ri-arrow-down-s-line text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-8 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="flex tab-nav">
                    <button class="tab-button flex-1 px-6 py-4 text-center font-medium border-b-2 border-transparent hover:border-primary hover:text-primary transition-colors active" data-tab="bidding">
                        <div class="w-5 h-5 mx-auto mb-1 flex items-center justify-center">
                            <i class="ri-auction-line"></i>
                        </div>
                        Items for Bidding
                    </button>
                    <button class="tab-button flex-1 px-6 py-4 text-center font-medium border-b-2 border-transparent hover:border-primary hover:text-primary transition-colors" data-tab="requests">
                        <div class="w-5 h-5 mx-auto mb-1 flex items-center justify-center">
                            <i class="ri-file-list-3-line"></i>
                        </div>
                        Procurement Requests
                    </button>
                    <button class="tab-button flex-1 px-6 py-4 text-center font-medium border-b-2 border-transparent hover:border-primary hover:text-primary transition-colors" data-tab="awards">
                        <div class="w-5 h-5 mx-auto mb-1 flex items-center justify-center">
                            <i class="ri-award-line"></i>
                        </div>
                        Notice of Awards
                    </button>
                    <button class="tab-button flex-1 px-6 py-4 text-center font-medium border-b-2 border-transparent hover:border-primary hover:text-primary transition-colors" data-tab="public-sale">
                        <div class="w-5 h-5 mx-auto mb-1 flex items-center justify-center">
                            <i class="ri-store-3-line"></i>
                        </div>
                        Public Sale Items
                    </button>
                    <button class="tab-button flex-1 px-6 py-4 text-center font-medium border-b-2 border-transparent hover:border-primary hover:text-primary transition-colors" data-tab="monitoring">
                        <div class="w-5 h-5 mx-auto mb-1 flex items-center justify-center">
                            <i class="ri-bar-chart-box-line"></i>
                        </div>
                        Monitoring Report
                    </button>
                </nav>
            </div>
            <div id="bidding" class="tab-content active p-6">
                <div class="flex flex-col lg:flex-row gap-6 mb-6">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" id="bidding-search" placeholder="Search items for bidding..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
                                <i class="ri-search-line text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="relative">
                            <select id="year-filter" class="appearance-none pl-10 pr-8 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                            </select>
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none">
                                <i class="ri-calendar-line text-gray-400"></i>
                            </div>
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none">
                                <i class="ri-arrow-down-s-line text-gray-400"></i>
                            </div>
                        </div>
                        <div class="relative">
                            <select id="status-filter" class="appearance-none pl-10 pr-8 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                                <option value="all">All Status</option>
                                <option value="open">Open</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="closed">Closed</option>
                            </select>
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none">
                                <i class="ri-filter-line text-gray-400"></i>
                            </div>
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none">
                                <i class="ri-arrow-down-s-line text-gray-400"></i>
                            </div>
                        </div>
                        <div class="relative">
                            <select id="category-filter" class="appearance-none pl-10 pr-8 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                                <option value="all">All Categories</option>
                                <option value="goods">Goods</option>
                                <option value="services">Services</option>
                                <option value="infrastructure">Infrastructure</option>
                            </select>
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none">
                                <i class="ri-price-tag-3-line text-gray-400"></i>
                            </div>
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none">
                                <i class="ri-arrow-down-s-line text-gray-400"></i>
                            </div>
                        </div>
                        <button class="px-4 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm whitespace-nowrap !rounded-button">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-download-line"></i>
                            </div>
                        </button>
                    </div>
                </div>
                <div class="grid gap-4" id="bidding-items">
                    <!-- Original 3 items remain the same -->
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-open">Open</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-001</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Supply and Delivery of Office Equipment and Furniture</h3>
                                <p class="text-gray-600 mb-4">Procurement of various office equipment including computers, printers, desks, and chairs for the main office building renovation project.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱2,450,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">January 15, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">January 20, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-ongoing">Ongoing</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-002</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Legal Research Database Subscription Services</h3>
                                <p class="text-gray-600 mb-4">Annual subscription for comprehensive legal research database access including case law, statutes, and legal journals for all OSG divisions.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱1,200,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">December 28, 2024</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">January 5, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-closed">Closed</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2024-045</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Building Maintenance and Janitorial Services</h3>
                                <p class="text-gray-600 mb-4">Comprehensive building maintenance including cleaning, security, landscaping, and general upkeep services for OSG facilities.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱3,800,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">December 15, 2024</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">December 20, 2024</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Additional 10 new items -->
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-open">Open</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-003</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Network Infrastructure Upgrade Project</h3>
                                <p class="text-gray-600 mb-4">Comprehensive upgrade of network infrastructure including switches, routers, and security appliances for enhanced connectivity and cybersecurity.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱4,800,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">February 5, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">February 12, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-open">Open</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-004</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Digital Document Management System</h3>
                                <p class="text-gray-600 mb-4">Implementation of enterprise-wide document management system with workflow automation and advanced search capabilities.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱3,200,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">February 20, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">February 27, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-ongoing">Ongoing</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-005</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Conference Room Audio-Visual Equipment</h3>
                                <p class="text-gray-600 mb-4">Supply and installation of modern audio-visual equipment for conference rooms including projectors, screens, and video conferencing systems.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱1,850,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">March 5, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">March 12, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-ongoing">Ongoing</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-006</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Security System Enhancement</h3>
                                <p class="text-gray-600 mb-4">Installation of integrated security system including CCTV cameras, access control, and monitoring equipment for improved facility security.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱2,750,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">March 15, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">March 22, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-closed">Closed</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-007</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Professional Development Training Services</h3>
                                <p class="text-gray-600 mb-4">Comprehensive training program for legal professionals including workshops, seminars, and certification courses for staff development.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱1,500,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">March 25, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">April 1, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-open">Open</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-008</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Library Management System Software</h3>
                                <p class="text-gray-600 mb-4">Modern library management system with digital cataloging, borrowing tracking, and integration with legal research databases.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱2,100,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">April 10, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">April 17, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-open">Open</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-009</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Vehicle Fleet Management System</h3>
                                <p class="text-gray-600 mb-4">Implementation of fleet management software with GPS tracking, maintenance scheduling, and fuel consumption monitoring capabilities.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱1,950,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">April 20, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">April 27, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-ongoing">Ongoing</span>
                                    <span class="text-sm text-gray-500">Ref: BID-2025-010</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Office Space Renovation Project</h3>
                                <p class="text-gray-600 mb-4">Comprehensive renovation of office spaces including electrical systems upgrade, lighting improvements, and modern workspace design implementation.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱5,500,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Submission:</span>
                                        <div class="font-medium">May 5, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Bid Opening:</span>
                                        <div class="font-medium">May 12, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button onclick="viewBidDetails(this)" class="view-details-btn px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">View Details</button>
                                <button onclick="downloadBidDocument(this)" class="download-btn px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center mt-8">
                    <nav class="pagination-nav flex items-center gap-2">
                        <button data-page="prev" class="px-3 py-2 text-gray-500 hover:text-primary transition-colors">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-arrow-left-line"></i>
                            </div>
                        </button>
                        <button data-page-num="1" class="px-3 py-2 bg-primary text-white rounded">1</button>
                        <button data-page-num="2" class="px-3 py-2 text-gray-700 hover:text-primary transition-colors">2</button>
                        <button data-page-num="3" class="px-3 py-2 text-gray-700 hover:text-primary transition-colors">3</button>
                        <span class="px-3 py-2 text-gray-500">...</span>
                        <button data-page-num="5" class="px-3 py-2 text-gray-700 hover:text-primary transition-colors">5</button>
                        <button data-page="next" class="px-3 py-2 text-gray-500 hover:text-primary transition-colors">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-arrow-right-line"></i>
                            </div>
                        </button>
                    </nav>
                </div>
            </div>
            <div id="requests" class="tab-content p-6">
                <div class="flex flex-col lg:flex-row gap-6 mb-6">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" placeholder="Search procurement requests..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
                                <i class="ri-search-line text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex items-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-calendar-line"></i>
                            </div>
                            Date Range
                        </button>
                        <button class="flex items-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-building-line"></i>
                            </div>
                            Department
                        </button>
                        <button class="px-4 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm whitespace-nowrap !rounded-button">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-download-line"></i>
                            </div>
                        </button>
                    </div>
                </div>
                <div class="grid gap-4">
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-ongoing">Processing</span>
                                    <span class="text-sm text-gray-500">Ref: PR-2025-003</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Legal Library Books and Publications</h3>
                                <p class="text-gray-600 mb-4">Request for procurement of updated legal reference books, law journals, and digital publications for the OSG library.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Requesting Unit:</span>
                                        <div class="font-medium">Legal Research Division</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Date Submitted:</span>
                                        <div class="font-medium">January 8, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Estimated Budget:</span>
                                        <div class="font-medium">₱850,000.00</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    View Details
                                </button>
                                <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-awarded">Approved</span>
                                    <span class="text-sm text-gray-500">Ref: PR-2025-001</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">IT Infrastructure Upgrade Project</h3>
                                <p class="text-gray-600 mb-4">Comprehensive IT infrastructure upgrade including servers, network equipment, and security systems for enhanced digital services.</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Requesting Unit:</span>
                                        <div class="font-medium">Information Technology Division</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Date Submitted:</span>
                                        <div class="font-medium">December 20, 2024</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Approved Budget:</span>
                                        <div class="font-medium">₱5,200,000.00</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    View Details
                                </button>
                                <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="awards" class="tab-content p-6">
                <div class="flex flex-col lg:flex-row gap-6 mb-6">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" placeholder="Search notice of awards..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
                                <i class="ri-search-line text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex items-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-calendar-line"></i>
                            </div>
                            Award Date
                        </button>
                        <button class="flex items-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-money-dollar-circle-line"></i>
                            </div>
                            Amount Range
                        </button>
                        <button class="px-4 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm whitespace-nowrap !rounded-button">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-download-line"></i>
                            </div>
                        </button>
                    </div>
                </div>
                <div class="grid gap-4">
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-awarded">Awarded</span>
                                    <span class="text-sm text-gray-500">NOA-2024-089</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Office Supplies and Materials</h3>
                                <p class="text-gray-600 mb-4">Annual procurement of office supplies including paper, stationery, toner cartridges, and other consumable materials.</p>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Winning Bidder:</span>
                                        <div class="font-medium">Metro Office Solutions Inc.</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Contract Amount:</span>
                                        <div class="font-medium">₱1,850,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Award Date:</span>
                                        <div class="font-medium">December 18, 2024</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Contract Period:</span>
                                        <div class="font-medium">12 months</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    View Award
                                </button>
                                <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-awarded">Awarded</span>
                                    <span class="text-sm text-gray-500">NOA-2024-087</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Vehicle Maintenance Services</h3>
                                <p class="text-gray-600 mb-4">Comprehensive vehicle maintenance and repair services for the OSG official vehicle fleet including regular servicing and emergency repairs.</p>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Winning Bidder:</span>
                                        <div class="font-medium">Premium Auto Services Corp.</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Contract Amount:</span>
                                        <div class="font-medium">₱2,100,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Award Date:</span>
                                        <div class="font-medium">December 10, 2024</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Contract Period:</span>
                                        <div class="font-medium">24 months</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    View Award
                                </button>
                                <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="public-sale" class="tab-content p-6">
                <div class="flex flex-col lg:flex-row gap-6 mb-6">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" placeholder="Search public sale items..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
                                <i class="ri-search-line text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex items-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-price-tag-3-line"></i>
                            </div>
                            Item Type
                        </button>
                        <button class="flex items-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-map-pin-line"></i>
                            </div>
                            Location
                        </button>
                        <button class="px-4 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm whitespace-nowrap !rounded-button">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-download-line"></i>
                            </div>
                        </button>
                    </div>
                </div>
                <div class="grid gap-4">
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-open">Available</span>
                                    <span class="text-sm text-gray-500">PS-2025-001</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Decommissioned Office Equipment</h3>
                                <p class="text-gray-600 mb-4">Various office equipment including computers, printers, and furniture declared as surplus and available for public sale through sealed bidding.</p>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Item Category:</span>
                                        <div class="font-medium">Office Equipment</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Starting Price:</span>
                                        <div class="font-medium">₱125,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Sale Date:</span>
                                        <div class="font-medium">January 25, 2025</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Inspection Date:</span>
                                        <div class="font-medium">January 20-24, 2025</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    View Details
                                </button>
                                <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="procurement-item bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all">
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="status-badge status-closed">Sold</span>
                                    <span class="text-sm text-gray-500">PS-2024-025</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Surplus Vehicles</h3>
                                <p class="text-gray-600 mb-4">Government vehicles that have reached end of service life and are being disposed of through public auction as per government regulations.</p>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-500">Item Category:</span>
                                        <div class="font-medium">Vehicles</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Final Price:</span>
                                        <div class="font-medium">₱450,000.00</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Sale Date:</span>
                                        <div class="font-medium">December 15, 2024</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Winning Bidder:</span>
                                        <div class="font-medium">Manila Auto Trading Co.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    View Details
                                </button>
                                <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm !rounded-button whitespace-nowrap">
                                    <div class="w-4 h-4 inline-flex items-center justify-center mr-1">
                                        <i class="ri-download-line"></i>
                                    </div>
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="monitoring" class="tab-content p-6">
                <div class="flex flex-col lg:flex-row gap-6 mb-6">
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Procurement Monitoring Report</h2>
                        <p class="text-gray-600">Comprehensive monitoring and tracking of all procurement activities and performance metrics</p>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex items-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm whitespace-nowrap">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-calendar-line"></i>
                            </div>
                            Quarter
                        </button>
                        <button class="px-4 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm whitespace-nowrap !rounded-button">
                            <div class="w-4 h-4 flex items-center justify-center">
                                <i class="ri-download-line"></i>
                            </div>
                            Export Report
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <i class="ri-file-list-3-line text-blue-600"></i>
                                </div>
                            </div>
                            <span class="text-2xl font-bold text-blue-600">127</span>
                        </div>
                        <h3 class="font-semibold text-gray-900">Total Procurements</h3>
                        <p class="text-sm text-gray-500">This year</p>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <i class="ri-money-dollar-circle-line text-green-600"></i>
                                </div>
                            </div>
                            <span class="text-2xl font-bold text-green-600">₱45.2M</span>
                        </div>
                        <h3 class="font-semibold text-gray-900">Total Value</h3>
                        <p class="text-sm text-gray-500">Contracts awarded</p>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <i class="ri-time-line text-yellow-600"></i>
                                </div>
                            </div>
                            <span class="text-2xl font-bold text-yellow-600">18</span>
                        </div>
                        <h3 class="font-semibold text-gray-900">Avg. Days</h3>
                        <p class="text-sm text-gray-500">Processing time</p>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <div class="w-6 h-6 flex items-center justify-center">
                                    <i class="ri-percent-line text-purple-600"></i>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-bold text-purple-600">94.5%</span>
                            </div>
                        </div>
                        <h3 class="font-semibold text-gray-900">Success Rate</h3>
                        <p class="text-sm text-gray-500">Completed on time</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quarterly Performance</h3>
                        <div id="quarterly-chart" style="height: 300px;"></div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Procurement by Category</h3>
                        <div id="category-chart" style="height: 300px;"></div>
                    </div>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Reports</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <div class="w-5 h-5 flex items-center justify-center">
                                        <i class="ri-file-text-line text-blue-600"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Q4 2024 Procurement Report</h4>
                                    <p class="text-sm text-gray-500">Comprehensive quarterly report with detailed analytics</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Dec 31, 2024</span>
                                <button class="px-3 py-1 bg-primary text-white rounded text-sm hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                                    Download
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <div class="w-5 h-5 flex items-center justify-center">
                                        <i class="ri-bar-chart-box-line text-green-600"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Annual Performance Summary 2024</h4>
                                    <p class="text-sm text-gray-500">Year-end performance metrics and achievements</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Jan 15, 2025</span>
                                <button class="px-3 py-1 bg-primary text-white rounded text-sm hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                                    Download
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <div class="w-5 h-5 flex items-center justify-center">
                                        <i class="ri-pie-chart-line text-yellow-600"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Vendor Performance Analysis</h4>
                                    <p class="text-sm text-gray-500">Detailed analysis of supplier performance and ratings</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Jan 10, 2025</span>
                                <button class="px-3 py-1 bg-primary text-white rounded text-sm hover:bg-blue-700 transition-colors !rounded-button whitespace-nowrap">
                                    Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<script id="tab-navigation-script">
    document.addEventListener("DOMContentLoaded", function() {
        const tabButtons = document.querySelectorAll(".tab-button");
        const tabContents = document.querySelectorAll(".tab-content");
        tabButtons.forEach((button) => {
            button.addEventListener("click", function() {
                const targetTab = this.getAttribute("data-tab");
                tabButtons.forEach((btn) => {
                    btn.classList.remove("active", "border-primary", "text-primary");
                    btn.classList.add("text-gray-600");
                });
                tabContents.forEach((content) => {
                    content.classList.remove("active");
                });
                this.classList.add("active", "border-primary", "text-primary");
                this.classList.remove("text-gray-600");
                document.getElementById(targetTab).classList.add("active");
            });
        });
        tabButtons[0].classList.add("border-primary", "text-primary");
        tabButtons[0].classList.remove("text-gray-600");
    });
</script>
<script id="bid-actions-script">
    function viewBidDetails(button) {
        const bidItem = button.closest(".procurement-item");
        const bidRef = bidItem.querySelector(".text-sm.text-gray-500").textContent;
        const bidTitle = bidItem.querySelector("h3").textContent;
        const bidStatus = bidItem.querySelector(".status-badge").textContent;
        const bidDesc = bidItem.querySelector("p").textContent;
        const budget = bidItem.querySelector(".font-medium").textContent;

        const modalHtml = `
    <div id="bid-details-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6">
          <div class="flex justify-between items-start mb-4">
            <h2 class="text-2xl font-bold text-gray-900">${bidTitle}</h2>
            <button onclick="closeModal('bid-details-modal')" class="text-gray-400 hover:text-gray-600">
              <i class="ri-close-line text-2xl"></i>
            </button>
          </div>
          <div class="space-y-4">
            <div class="flex items-center gap-3">
              <span class="status-badge ${bidStatus.toLowerCase() === "open" ? "status-open" : bidStatus.toLowerCase() === "ongoing" ? "status-ongoing" : "status-closed"}">${bidStatus}</span>
              <span class="text-sm text-gray-500">${bidRef}</span>
            </div>
            <p class="text-gray-600">${bidDesc}</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="bg-gray-50 p-4 rounded-lg">
                <span class="text-gray-500">Approved Budget</span>
                <div class="font-medium text-lg">${budget}</div>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <span class="text-gray-500">Status</span>
                <div class="font-medium text-lg">${bidStatus}</div>
              </div>
            </div>
            <div class="border-t pt-4 mt-4">
              <h3 class="font-semibold text-lg mb-3">Bid Documents</h3>
              <div class="space-y-2">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                  <div class="flex items-center gap-3">
                    <i class="ri-file-text-line text-primary"></i>
                    <span>Technical Specifications</span>
                  </div>
                  <button onclick="downloadDocument('${bidRef}-tech-specs.pdf')" class="text-primary hover:text-blue-700">
                    <i class="ri-download-line"></i>
                  </button>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                  <div class="flex items-center gap-3">
                    <i class="ri-file-list-line text-primary"></i>
                    <span>Terms of Reference</span>
                  </div>
                  <button onclick="downloadDocument('${bidRef}-tor.pdf')" class="text-primary hover:text-blue-700">
                    <i class="ri-download-line"></i>
                  </button>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                  <div class="flex items-center gap-3">
                    <i class="ri-file-paper-line text-primary"></i>
                    <span>Bid Forms</span>
                  </div>
                  <button onclick="downloadDocument('${bidRef}-forms.pdf')" class="text-primary hover:text-blue-700">
                    <i class="ri-download-line"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
          <button onclick="closeModal('bid-details-modal')" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors text-sm !rounded-button">Close</button>
          <button onclick="downloadAllDocuments('${bidRef}')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button">
            Download All Documents
          </button>
        </div>
      </div>
    </div>
  `;

        document.body.insertAdjacentHTML("beforeend", modalHtml);
    }

    function downloadBidDocument(button) {
        const bidItem = button.closest(".procurement-item");
        const bidRef = bidItem.querySelector(".text-sm.text-gray-500").textContent;

        const modalHtml = `
    <div id="download-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg max-w-md w-full mx-4">
        <div class="p-6">
          <div class="flex justify-between items-start mb-4">
            <h2 class="text-xl font-bold text-gray-900">Download Documents</h2>
            <button onclick="closeModal('download-modal')" class="text-gray-400 hover:text-gray-600">
              <i class="ri-close-line text-2xl"></i>
            </button>
          </div>
          <div class="space-y-3">
            <button onclick="downloadDocument('${bidRef}-tech-specs.pdf')" class="w-full flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
              <div class="flex items-center gap-3">
                <i class="ri-file-text-line text-primary"></i>
                <span>Technical Specifications</span>
              </div>
              <i class="ri-download-line text-primary"></i>
            </button>
            <button onclick="downloadDocument('${bidRef}-tor.pdf')" class="w-full flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
              <div class="flex items-center gap-3">
                <i class="ri-file-list-line text-primary"></i>
                <span>Terms of Reference</span>
              </div>
              <i class="ri-download-line text-primary"></i>
            </button>
            <button onclick="downloadDocument('${bidRef}-forms.pdf')" class="w-full flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
              <div class="flex items-center gap-3">
                <i class="ri-file-paper-line text-primary"></i>
                <span>Bid Forms</span>
              </div>
              <i class="ri-download-line text-primary"></i>
            </button>
          </div>
        </div>
        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
          <button onclick="closeModal('download-modal')" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors text-sm !rounded-button">Cancel</button>
          <button onclick="downloadAllDocuments('${bidRef}')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors text-sm !rounded-button">
            Download All
          </button>
        </div>
      </div>
    </div>
  `;

        document.body.insertAdjacentHTML("beforeend", modalHtml);
    }

    function downloadDocument(filename) {
        const downloadToast = `
    <div id="download-toast" class="fixed bottom-4 right-4 bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 z-50">
      <i class="ri-download-line"></i>
      <span>Downloading ${filename}...</span>
    </div>
  `;

        document.body.insertAdjacentHTML("beforeend", downloadToast);

        setTimeout(() => {
            const toast = document.getElementById("download-toast");
            if (toast) {
                toast.remove();
            }
        }, 3000);
    }

    function downloadAllDocuments(bidRef) {
        downloadDocument(`${bidRef}-all-documents.zip`);
        closeModal("download-modal");
        closeModal("bid-details-modal");
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.remove();
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        const yearFilter = document.getElementById("year-filter");
        const statusFilter = document.getElementById("status-filter");
        const categoryFilter = document.getElementById("category-filter");
        const searchInput = document.getElementById("bidding-search");
        const biddingItems = document.querySelectorAll(".procurement-item");

        function filterItems() {
            const selectedYear = yearFilter.value;
            const selectedStatus = statusFilter.value;
            const selectedCategory = categoryFilter.value;
            const searchTerm = searchInput.value.toLowerCase();
            biddingItems.forEach((item) => {
                const refNumber = item.querySelector(
                    ".text-sm.text-gray-500",
                ).textContent;
                const status = item
                    .querySelector(".status-badge")
                    .textContent.toLowerCase();
                const title = item.querySelector("h3").textContent.toLowerCase();
                const description = item.querySelector("p").textContent.toLowerCase();
                const yearMatch = refNumber.includes(`BID-${selectedYear}`);
                const statusMatch =
                    selectedStatus === "all" || status.includes(selectedStatus);
                let categoryMatch = true;
                if (selectedCategory !== "all") {
                    if (selectedCategory === "goods") {
                        categoryMatch =
                            title.includes("supply") ||
                            title.includes("equipment") ||
                            title.includes("furniture");
                    } else if (selectedCategory === "services") {
                        categoryMatch =
                            title.includes("service") ||
                            title.includes("maintenance") ||
                            title.includes("subscription");
                    } else if (selectedCategory === "infrastructure") {
                        categoryMatch =
                            title.includes("infrastructure") ||
                            title.includes("renovation") ||
                            title.includes("building");
                    }
                }
                const searchMatch =
                    searchTerm === "" ||
                    title.includes(searchTerm) ||
                    description.includes(searchTerm) ||
                    refNumber.toLowerCase().includes(searchTerm);
                item.style.display =
                    yearMatch && statusMatch && categoryMatch && searchMatch ?
                    "block" :
                    "none";
            });
        }
        yearFilter.addEventListener("change", filterItems);
        statusFilter.addEventListener("change", filterItems);
        categoryFilter.addEventListener("change", filterItems);
        searchInput.addEventListener("input", filterItems);
        // Initial filter
        filterItems();

        function toggleDropdown(button, dropdown) {
            dropdown.classList.toggle("show");
            document.addEventListener("click", function closeDropdown(e) {
                if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.remove("show");
                    document.removeEventListener("click", closeDropdown);
                }
            });
        }

        function applyFilters() {
            const selectedYear = document.querySelector(".year-filter:checked")?.value;
            const selectedStatuses = Array.from(
                document.querySelectorAll(".status-filter:checked"),
            ).map((cb) => cb.value);
            const selectedCategories = Array.from(
                document.querySelectorAll(".category-filter:checked"),
            ).map((cb) => cb.value);
            const items = document.querySelectorAll(".procurement-item");
            items.forEach((item) => {
                const refNumber = item.querySelector(
                    ".text-sm.text-gray-500",
                ).textContent;
                const statusBadge = item.querySelector(".status-badge");
                const status = statusBadge ?
                    statusBadge.textContent.toLowerCase().trim() :
                    "";
                const yearMatch = refNumber.includes(`BID-${selectedYear}`);
                const statusMatch =
                    selectedStatuses.length === 0 ||
                    selectedStatuses.some((s) => status.includes(s));
                // For demo purposes, we'll assign categories based on the title
                const title = item.querySelector("h3").textContent.toLowerCase();
                let category = "goods";
                if (title.includes("service")) category = "services";
                if (
                    title.includes("infrastructure") ||
                    title.includes("renovation") ||
                    title.includes("building")
                )
                    category = "infrastructure";
                const categoryMatch =
                    selectedCategories.length === 0 ||
                    selectedCategories.includes(category);
                item.style.display =
                    yearMatch && statusMatch && categoryMatch ? "block" : "none";
            });
        }
        if (yearFilterBtn && yearFilterDropdown) {
            yearFilterBtn.addEventListener("click", function(e) {
                e.stopPropagation();
                statusFilterDropdown?.classList.remove("show");
                categoryFilterDropdown?.classList.remove("show");
                toggleDropdown(yearFilterBtn, yearFilterDropdown);
            });
        }
        if (statusFilterBtn && statusFilterDropdown) {
            statusFilterBtn.addEventListener("click", function(e) {
                e.stopPropagation();
                yearFilterDropdown?.classList.remove("show");
                categoryFilterDropdown?.classList.remove("show");
                toggleDropdown(statusFilterBtn, statusFilterDropdown);
                statusFilterBtn.setAttribute(
                    "aria-expanded",
                    statusFilterDropdown.classList.contains("show").toString(),
                );
            });
            const applyStatusFilterBtn = document.getElementById("apply-status-filter");
            if (applyStatusFilterBtn) {
                applyStatusFilterBtn.addEventListener("click", function() {
                    applyFilters();
                    statusFilterDropdown.classList.remove("show");
                    statusFilterBtn.setAttribute("aria-expanded", "false");
                });
            }
        }
        if (categoryFilterBtn && categoryFilterDropdown) {
            categoryFilterBtn.addEventListener("click", function(e) {
                e.stopPropagation();
                yearFilterDropdown?.classList.remove("show");
                statusFilterDropdown?.classList.remove("show");
                toggleDropdown(categoryFilterBtn, categoryFilterDropdown);
            });
        }
        // Add event listeners for all filter changes
        document
            .querySelectorAll(".year-filter, .status-filter, .category-filter")
            .forEach((filter) => {
                filter.addEventListener("change", function() {
                    applyFilters();
                });
            });
        // Initial filter application
        applyFilters();
    });
</script>
<script id="search-functionality-script">
    document.addEventListener("DOMContentLoaded", function() {
        const itemsPerPage = 5;
        let currentPage = 1;

        function displayItems(items, page) {
            const start = (page - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            items.forEach((item, index) => {
                if (index >= start && index < end) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        }

        function setupPagination(items, wrapper) {
            const pageCount = Math.ceil(items.length / itemsPerPage);
            const paginationEl = wrapper.querySelector(".pagination-nav");
            if (!paginationEl) return;
            const prevBtn = paginationEl.querySelector('[data-page="prev"]');
            const nextBtn = paginationEl.querySelector('[data-page="next"]');
            const pageButtons = paginationEl.querySelectorAll("[data-page-num]");
            prevBtn?.addEventListener("click", () => {
                if (currentPage > 1) {
                    currentPage--;
                    displayItems(items, currentPage);
                    updatePaginationUI();
                }
            });
            nextBtn?.addEventListener("click", () => {
                if (currentPage < pageCount) {
                    currentPage++;
                    displayItems(items, currentPage);
                    updatePaginationUI();
                }
            });
            pageButtons.forEach((button) => {
                button.addEventListener("click", () => {
                    currentPage = parseInt(button.getAttribute("data-page-num"));
                    displayItems(items, currentPage);
                    updatePaginationUI();
                });
            });

            function updatePaginationUI() {
                pageButtons.forEach((button) => {
                    const pageNum = parseInt(button.getAttribute("data-page-num"));
                    if (pageNum === currentPage) {
                        button.classList.add("bg-primary", "text-white");
                        button.classList.remove("text-gray-700", "hover:text-primary");
                    } else {
                        button.classList.remove("bg-primary", "text-white");
                        button.classList.add("text-gray-700", "hover:text-primary");
                    }
                });
                prevBtn.classList.toggle("text-gray-300", currentPage === 1);
                nextBtn.classList.toggle("text-gray-300", currentPage === pageCount);
            }
            updatePaginationUI();
        }

        function initializeTabContent() {
            const currentTab = document.querySelector(".tab-content.active");
            if (!currentTab) return;
            const items = Array.from(currentTab.querySelectorAll(".procurement-item"));
            displayItems(items, currentPage);
            setupPagination(items, currentTab);
        }
        const searchInputs = document.querySelectorAll('input[type="text"]');
        const yearSelector = document.getElementById("year-selector");
        searchInputs.forEach((input) => {
            input.addEventListener("input", function() {
                const searchTerm = this.value.toLowerCase();
                const currentTab = document.querySelector(".tab-content.active");
                const items = Array.from(
                    currentTab?.querySelectorAll(".procurement-item") || [],
                );
                const filteredItems = items.filter((item) => {
                    const text = item.textContent.toLowerCase();
                    const matches = text.includes(searchTerm);
                    item.style.display = matches ? "block" : "none";
                    return matches;
                });
                currentPage = 1;
                displayItems(filteredItems, currentPage);
                setupPagination(filteredItems, currentTab);
            });
        });
        if (yearSelector) {
            yearSelector.addEventListener("change", function() {
                currentPage = 1;
                initializeTabContent();
            });
        }
        const filterCheckboxes = document.querySelectorAll(
            ".status-filter, .category-filter",
        );
        filterCheckboxes.forEach((checkbox) => {
            checkbox.addEventListener("change", function() {
                currentPage = 1;
                initializeTabContent();
            });
        });
        document.querySelectorAll(".tab-button").forEach((button) => {
            button.addEventListener("click", () => {
                currentPage = 1;
                setTimeout(initializeTabContent, 0);
            });
        });
        initializeTabContent();
    });
</script>
<script id="charts-script">
    document.addEventListener("DOMContentLoaded", function() {
        const quarterlyChart = echarts.init(
            document.getElementById("quarterly-chart"),
        );
        const categoryChart = echarts.init(document.getElementById("category-chart"));
        const quarterlyOption = {
            animation: false,
            grid: {
                top: 20,
                right: 20,
                bottom: 40,
                left: 40
            },
            xAxis: {
                type: "category",
                data: ["Q1 2024", "Q2 2024", "Q3 2024", "Q4 2024"],
                axisLabel: {
                    color: "#1f2937"
                },
            },
            yAxis: {
                type: "value",
                axisLabel: {
                    color: "#1f2937"
                },
            },
            series: [{
                data: [28, 35, 32, 42],
                type: "line",
                smooth: true,
                lineStyle: {
                    color: "rgba(87, 181, 231, 1)",
                    width: 3
                },
                itemStyle: {
                    color: "rgba(87, 181, 231, 1)"
                },
                areaStyle: {
                    color: "rgba(87, 181, 231, 0.1)"
                },
                showSymbol: false,
            }, ],
            tooltip: {
                backgroundColor: "rgba(255, 255, 255, 0.9)",
                textStyle: {
                    color: "#1f2937"
                },
            },
        };
        const categoryOption = {
            animation: false,
            grid: {
                top: 20,
                right: 20,
                bottom: 20,
                left: 20
            },
            series: [{
                type: "pie",
                radius: ["40%", "70%"],
                data: [{
                        value: 45,
                        name: "Goods",
                        itemStyle: {
                            color: "rgba(87, 181, 231, 1)"
                        },
                    },
                    {
                        value: 32,
                        name: "Services",
                        itemStyle: {
                            color: "rgba(141, 211, 199, 1)"
                        },
                    },
                    {
                        value: 28,
                        name: "Infrastructure",
                        itemStyle: {
                            color: "rgba(251, 191, 114, 1)"
                        },
                    },
                    {
                        value: 22,
                        name: "Consulting",
                        itemStyle: {
                            color: "rgba(252, 141, 98, 1)"
                        },
                    },
                ],
                label: {
                    color: "#1f2937"
                },
                itemStyle: {
                    borderRadius: 8
                },
            }, ],
            tooltip: {
                backgroundColor: "rgba(255, 255, 255, 0.9)",
                textStyle: {
                    color: "#1f2937"
                },
            },
        };
        quarterlyChart.setOption(quarterlyOption);
        categoryChart.setOption(categoryOption);
        window.addEventListener("resize", function() {
            quarterlyChart.resize();
            categoryChart.resize();
        });
    });
</script>