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

        .hero-content h2 {
            font-size: 2.25rem !important;
        }

        .hero-content p {
            font-size: 1.125rem !important;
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
        /* padding: 4rem 1rem; */
    }

    @media (max-width: 640px) {
        section {
            padding: 2rem 1rem;
        }

        .hero-section {
            min-height: 400px !important;
        }

        .slider-controls {
            bottom: 1rem;
        }
    }

    .bg-nav-top {
        background: #071524;
    }

    .bg-nav-main {
        --tw-bg-opacity: 1;
        background: linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(2, 0, 112, 1) 100%);
    }




    :where([class^="ri-"])::before {
        content: "\f3c2";
    }


    .hero-bg {
        background-image: url('https://readdy.ai/api/search-image?query=modern%20government%20building%20with%20Philippine%20flag%20and%20elegant%20architecture%2C%20professional%20legal%20office%20environment%20with%20marble%20columns%20and%20formal%20atmosphere%2C%20natural%20lighting%2C%20high%20quality%20photography%2C%20governmental%20authority%20setting&width=1920&height=800&seq=hero1&orientation=landscape');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }


    .hero-bg-history {
        background: linear-gradient(135deg, rgba(30, 58, 138, 0.9), rgba(30, 58, 138, 0.7)), url('https://readdy.ai/api/search-image?query=historic%20Philippine%20government%20building%20with%20colonial%20architecture%20and%20modern%20elements%2C%20elegant%20facade%20with%20Philippine%20flag%20and%20formal%20columns%2C%20sepia%20toned%20historical%20atmosphere%20with%20archival%20photography%20style%2C%20professional%20governmental%20setting&width=1920&height=600&seq=historyhero&orientation=landscape');
        background-size: cover;
        background-position: center;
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

    .slider-container {
        position: relative;
        overflow: hidden;
    }

    .slide {
        opacity: 0;
        visibility: hidden;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        transition: opacity 0.8s ease-in-out, visibility 0.8s ease-in-out;
    }

    .slide.active {
        opacity: 1;
        visibility: visible;
        position: relative;
    }

    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }



    /* EMPLOYEE CARD - DIRECTORY */

    .employee-card {
        transition: all 0.3s ease;
    }

    .employee-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .employee-photo {
        transition: all 0.3s ease;
    }

    .employee-card:hover .employee-photo {
        transform: scale(1.05);
    }

    .department-tag {
        transition: all 0.3s ease;
    }

    .employee-card:hover .department-tag {
        transform: scale(1.05);
    }



    /* CITIZEN'S CHARTER STYLE */

    .button-group {
        flex-direction: column;
        gap: 1rem;
    }

    .button-group button {
        width: auto;
    }

    .tab-buttons {
        flex-direction: column !important;
    }

    .tab-buttons button {
        width: auto !important;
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

    .accordion-item {
        border-bottom: 1px solid #e5e7eb;
    }

    .accordion-button {
        transition: all 0.3s ease;
    }

    .accordion-button:hover {
        background-color: #f9fafb;
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }

    .accordion-content.active {
        max-height: 1000px;
    }

    /* .tab-button {
        transition: all 0.3s ease;
    }

    .tab-button.active {
        background-color: #1e3a8a;
        color: white;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    } */


    /* FILTER BUTTON - - OPEN DATA */
    .filter-btn {
        transition: all 0.3s ease;
    }

    .filter-btn.active {
        background-color: #1e3a8a;
        color: white;
    }

    .dataset-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }

    .dataset-card:hover {
        border-color: #1e3a8a;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }





    /* GALLERY */
    .lightbox {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .lightbox.active {
        opacity: 1;
        visibility: visible;
    }

    .lightbox-content {
        position: relative;
        max-width: 90%;
        max-height: 90%;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        transform: scale(0.8);
        transition: transform 0.3s ease;
    }

    .lightbox.active .lightbox-content {
        transform: scale(1);
    }

    .album-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 9998;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        padding: 2rem;
    }

    .album-modal.active {
        opacity: 1;
        visibility: visible;
    }

    .album-modal-content {
        background: white;
        border-radius: 16px;
        max-width: 95%;
        max-height: 95%;
        width: 100%;
        overflow: hidden;
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }

    .album-modal.active .album-modal-content {
        transform: scale(1);
    }

    .zoom-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .zoom-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .zoom-image {
        max-width: 95%;
        max-height: 95%;
        object-fit: contain;
        transform: scale(0.8);
        transition: transform 0.3s ease;
    }

    .zoom-overlay.active .zoom-image {
        transform: scale(1);
    }

    .album-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .album-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .photo-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .photo-item:hover {
        transform: scale(1.05);
    }

    .filter-btn {
        transition: all 0.3s ease;
    }

    .filter-btn.active {
        background-color: #1e3a8a;
        color: white;
    }




    /* PROCUREMENT */
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-open {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .status-closed {
        background-color: #fee2e2;
        color: #dc2626;
    }

    .status-awarded {
        background-color: #d1fae5;
        color: #059669;
    }

    .status-ongoing {
        background-color: #fef3c7;
        color: #d97706;
    }

    .filter-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 10;
    }

    .filter-dropdown.show {
        display: block;
    }

    .procurement-item {
        transition: all 0.3s ease;
    }

    .procurement-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }


    /* CERTIFICATION */
    /* .custom-checkbox {
        appearance: none;
        width: 1.25rem;
        height: 1.25rem;
        border: 2px solid #d1d5db;
        border-radius: 4px;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .custom-checkbox:checked {
        background-color: #1e3a8a;
        border-color: #1e3a8a;
    }

    .custom-checkbox:checked::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 0.875rem;
        font-weight: bold;
    }

    .custom-checkbox:hover {
        border-color: #1e3a8a;
    }

    .custom-checkbox:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(30, 58, 138, 0.2);
    } */

    .file-upload-area {
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .file-upload-area:hover {
        border-color: #1e3a8a;
        background-color: #f8fafc;
    }

    .file-upload-area.dragover {
        border-color: #1e3a8a;
        background-color: #eff6ff;
    }

    .button-group {
        flex-direction: column;
        gap: 1rem;
    }

    .button-group button {
        width: 100%;
    }


    .custom-checkbox {
        appearance: none;
        width: 1.25rem;
        height: 1.25rem;
        border: 2px solid #d1d5db;
        border-radius: 4px;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .custom-checkbox:checked {
        background-color: #1e3a8a;
        border-color: #1e3a8a;
    }

    .custom-checkbox:checked::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 0.875rem;
        font-weight: bold;
    }

    .custom-checkbox:hover {
        border-color: #1e3a8a;
    }

    .custom-checkbox:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(30, 58, 138, 0.2);
    }

    .custom-radio {
        appearance: none;
        width: 1.25rem;
        height: 1.25rem;
        border: 2px solid #d1d5db;
        border-radius: 50%;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .custom-radio:checked {
        border-color: #1e3a8a;
    }

    .custom-radio:checked::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 0.5rem;
        height: 0.5rem;
        background-color: #1e3a8a;
        border-radius: 50%;
    }

    .captcha-container {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 1.5rem;
        text-align: center;
        font-family: monospace;
        font-size: 1.5rem;
        font-weight: bold;
        letter-spacing: 0.2em;
        color: #374151;
        user-select: none;
    }

    .center {
        text-align: center;
    }

    .all-caps {
        text-transform: uppercase;
    }

    .line-height-sm {
        line-height: 1rem;
    }
</style>