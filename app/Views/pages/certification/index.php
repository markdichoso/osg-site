<main class="min-h-screen bg-gray-50">
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-primary mb-4 font-['Outfit']">Case Certification Request Form</h1>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Submit your request for case certification documents. Please fill out all required fields and upload the necessary supporting documents.</p>
                </div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-primary text-white p-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 flex items-center justify-center">
                                <i class="ri-file-text-line text-2xl"></i>
                            </div>
                            <h2 class="text-xl font-semibold">Request Form</h2>
                        </div>
                    </div>
                    <form id="certificationForm" class="p-8 space-y-8">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-primary mb-4 flex items-center">
                                <div class="w-6 h-6 flex items-center justify-center mr-2">
                                    <i class="ri-user-line"></i>
                                </div>
                                Personal Details
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="fullName" class="block text-sm font-medium text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="fullName" name="fullName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                </div>
                                <div>
                                    <label for="contactNumber" class="block text-sm font-medium text-gray-700 mb-2">Contact Number <span class="text-red-500">*</span></label>
                                    <input type="tel" id="contactNumber" name="contactNumber" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="mailingAddress" class="block text-sm font-medium text-gray-700 mb-2">Mailing Address <span class="text-red-500">*</span></label>
                                    <textarea id="mailingAddress" name="mailingAddress" rows="3" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm resize-none"></textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label for="emailAddress" class="block text-sm font-medium text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label>
                                    <input type="email" id="emailAddress" name="emailAddress" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="idUpload" class="block text-sm font-medium text-gray-700 mb-2">Upload ID Document <span class="text-red-500">*</span></label>
                                    <div class="file-upload-area" onclick="document.getElementById('idUpload').click()">
                                        <input type="file" id="idUpload" name="idUpload" accept=".pdf,.jpg,.jpeg,.png" required class="hidden">
                                        <div class="w-12 h-12 flex items-center justify-center mx-auto mb-3">
                                            <i class="ri-upload-cloud-2-line text-3xl text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-600 mb-2">Click to upload or drag and drop</p>
                                        <p class="text-sm text-gray-500">PDF, JPG, JPEG, PNG (Max 10MB)</p>
                                        <div id="idFileName" class="mt-2 text-sm text-green-600 hidden"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-primary mb-4 flex items-center">
                                <div class="w-6 h-6 flex items-center justify-center mr-2">
                                    <i class="ri-file-list-3-line"></i>
                                </div>
                                Details of Request
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="caseNumber" class="block text-sm font-medium text-gray-700 mb-2">Case Number <span class="text-red-500">*</span></label>
                                    <input type="text" id="caseNumber" name="caseNumber" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                </div>
                                <div>
                                    <label for="caseTitle" class="block text-sm font-medium text-gray-700 mb-2">Case Title <span class="text-red-500">*</span></label>
                                    <input type="text" id="caseTitle" name="caseTitle" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                </div>
                                <div>
                                    <label for="natureOfCase" class="block text-sm font-medium text-gray-700 mb-2">Nature of Case <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <button type="button" id="natureDropdown" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm text-left bg-white flex items-center justify-between">
                                            <span id="natureSelected">Select Nature of Case</span>
                                            <div class="w-4 h-4 flex items-center justify-center">
                                                <i class="ri-arrow-down-s-line"></i>
                                            </div>
                                        </button>
                                        <div id="natureOptions" class="absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-lg shadow-lg z-10 hidden">
                                            <div class="p-2 space-y-1">
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Civil">Civil Case</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Criminal">Criminal Case</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Administrative">Administrative Case</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Constitutional">Constitutional Case</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Other">Other</button>
                                            </div>
                                        </div>
                                        <input type="hidden" id="natureOfCase" name="natureOfCase" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="documentType" class="block text-sm font-medium text-gray-700 mb-2">Document Type <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <button type="button" id="documentDropdown" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm text-left bg-white flex items-center justify-between">
                                            <span id="documentSelected">Select Document Type</span>
                                            <div class="w-4 h-4 flex items-center justify-center">
                                                <i class="ri-arrow-down-s-line"></i>
                                            </div>
                                        </button>
                                        <div id="documentOptions" class="absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-lg shadow-lg z-10 hidden">
                                            <div class="p-2 space-y-1">
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Decision">Decision</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Order">Order</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Letter">Letter</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Resolution">Resolution</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Certificate">Certificate</button>
                                                <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-sm" data-value="Other">Other</button>
                                            </div>
                                        </div>
                                        <input type="hidden" id="documentType" name="documentType" required>
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">Mode of Payment <span class="text-red-500">*</span></label>
                                    <div class="space-y-3">
                                        <label class="flex items-center space-x-3 cursor-pointer">
                                            <input type="radio" name="modeOfPayment" value="Bank Deposit Slip" class="custom-radio" required>
                                            <span class="text-sm text-gray-700">Bank Deposit Slip</span>
                                        </label>
                                        <label class="flex items-center space-x-3 cursor-pointer">
                                            <input type="radio" name="modeOfPayment" value="Online Bank Transfer" class="custom-radio" required>
                                            <span class="text-sm text-gray-700">Online Bank Transfer</span>
                                        </label>
                                        <label class="flex items-center space-x-3 cursor-pointer">
                                            <input type="radio" name="modeOfPayment" value="Postal Money Order" class="custom-radio" required>
                                            <span class="text-sm text-gray-700">Postal Money Order</span>
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <label for="amountPaid" class="block text-sm font-medium text-gray-700 mb-2">Amount Paid (PHP) <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm">₱</span>
                                        <input type="number" id="amountPaid" name="amountPaid" step="0.01" min="0" required class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label for="paymentProof" class="block text-sm font-medium text-gray-700 mb-2">Upload Proof of Payment <span class="text-red-500">*</span></label>
                                    <div class="file-upload-area" onclick="document.getElementById('paymentProof').click()">
                                        <input type="file" id="paymentProof" name="paymentProof" accept=".pdf,.jpg,.jpeg,.png" required class="hidden">
                                        <div class="w-12 h-12 flex items-center justify-center mx-auto mb-3">
                                            <i class="ri-upload-cloud-2-line text-3xl text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-600 mb-2">Click to upload or drag and drop</p>
                                        <p class="text-sm text-gray-500">PDF, JPG, JPEG, PNG (Max 10MB)</p>
                                        <div id="paymentFileName" class="mt-2 text-sm text-green-600 hidden"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-primary mb-4 flex items-center">
                                <div class="w-6 h-6 flex items-center justify-center mr-2">
                                    <i class="ri-shield-check-line"></i>
                                </div>
                                Data Privacy Notice
                            </h3>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 mb-4">
                                <div class="flex items-start space-x-3">
                                    <button type="button" id="privacyToggle" class="flex-shrink-0 w-6 h-6 flex items-center justify-center text-primary hover:text-blue-700 transition-colors">
                                        <i class="ri-arrow-right-s-line transform transition-transform" id="privacyArrow"></i>
                                    </button>
                                    <div class="flex-grow">
                                        <h4 class="font-medium text-gray-900 mb-2">Privacy Policy and Data Protection</h4>
                                        <div id="privacyContent" class="hidden text-sm text-gray-600 space-y-3" style="text-align: justify;">
                                            <p>The Office of the Solicitor General (OSG) collects some of your personal data when you transact with its employees and authorized representatives. This may include your name, mailing address, contact information, and government ID details. The OSG will use this information solely for documentation and processing purposes relative to your transaction/s with the Office.</p>

                                            <p>Only authorized personnel are permitted to have access to the collected information. As the Data Subject, you have the right to be informed of the personal information being collected, processed, and stored by the OSG, as well as to access, object, rectify, or erase the same.</p>

                                            <p>By submitting your data to the OSG, you are expressly consenting and authorizing the OSG to collect, process, and store such personal and/or sensitive personal information as may be needed in the course of your transaction/s.</p>

                                            <p>In all instances, the OSG shall ensure that processing your personal data shall strictly comply with the provisions of the Data Privacy Act and its Implementing Rules and Regulations and shall be consistent with the general data privacy principles of transparency, legitimate purpose, and proportionality.</p>
                                            <br><br>
                                        </div>
                                    </div>
                                </div>
                                <label class="flex items-start space-x-3 cursor-pointer">
                                    <input type="checkbox" id="privacy_Consent" name="privacyConsent" required class="custom-checkbox mt-1">
                                    <span class="text-sm text-gray-700">I have read and understood the Data Privacy Notice and consent to the collection, use, and processing of my personal information as described above. <span class="text-red-500">*</span></span>
                                </label>
                            </div>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-primary mb-4 flex items-center">
                                    <div class="w-6 h-6 flex items-center justify-center mr-2">
                                        <i class="ri-shield-keyhole-line"></i>
                                    </div>
                                    Security Verification
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                                    <div>
                                        <label for="captchaInput" class="block text-sm font-medium text-gray-700 mb-2">Enter the code shown <span class="text-red-500">*</span></label>
                                        <input type="text" id="captchaInput" name="captchaInput" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm uppercase" placeholder="Enter CAPTCHA">
                                    </div>
                                    <div class="text-center">
                                        <div class="captcha-container mb-3" id="captchaDisplay">LOADING</div>
                                        <button type="button" id="refreshCaptcha" class="text-primary hover:text-blue-700 transition-colors text-sm flex items-center justify-center mx-auto">
                                            <div class="w-4 h-4 flex items-center justify-center mr-1">
                                                <i class="ri-refresh-line"></i>
                                            </div>
                                            Refresh Code
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                                <button type="button" id="clearForm" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-button font-medium hover:bg-gray-50 transition-colors !rounded-button whitespace-nowrap">
                                    Clear Form
                                </button>
                                <button type="submit" id="submitBtn" disabled class="flex-1 px-6 py-3 bg-gray-400 text-white rounded-button font-medium cursor-not-allowed !rounded-button whitespace-nowrap">
                                    Submit Request
                                </button>
                            </div>
                    </form>
                </div>
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-primary mb-3 flex items-center">
                        <div class="w-6 h-6 flex items-center justify-center mr-2">
                            <i class="ri-information-line"></i>
                        </div>
                        Important Information
                    </h3>
                    <div class="space-y-3 text-sm text-gray-700">
                        <p><strong>Processing Time:</strong> Case certification requests are typically processed within 5-7 business days from receipt of complete requirements.</p>
                        <p><strong>Fees:</strong> Certification fees vary depending on the type and complexity of the document requested. Please refer to our fee schedule or contact our office for specific rates.</p>
                        <p><strong>Pickup:</strong> Certified documents can be picked up at our office or mailed to your provided address upon completion.</p>
                        <p><strong>Contact:</strong> For inquiries about your request, email certifications@osg.gov.ph or call (02) 8818-9001 to 09.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script id="dropdown-functionality-script">
    document.addEventListener("DOMContentLoaded", function() {
        const natureDropdown = document.getElementById("natureDropdown");
        const natureOptions = document.getElementById("natureOptions");
        const natureSelected = document.getElementById("natureSelected");
        const natureInput = document.getElementById("natureOfCase");
        const documentDropdown = document.getElementById("documentDropdown");
        const documentOptions = document.getElementById("documentOptions");
        const documentSelected = document.getElementById("documentSelected");
        const documentInput = document.getElementById("documentType");

        function setupDropdown(dropdown, options, selected, input) {
            dropdown.addEventListener("click", function(e) {
                e.preventDefault();
                options.classList.toggle("hidden");
            });
            options.addEventListener("click", function(e) {
                if (e.target.tagName === "BUTTON") {
                    e.preventDefault();
                    const value = e.target.getAttribute("data-value");
                    const text = e.target.textContent;
                    selected.textContent = text;
                    input.value = value;
                    options.classList.add("hidden");
                    const event = new Event("change", {
                        bubbles: true
                    });
                    input.dispatchEvent(event);
                }
            });
            document.addEventListener("click", function(e) {
                if (!dropdown.contains(e.target) && !options.contains(e.target)) {
                    options.classList.add("hidden");
                }
            });
        }
        setupDropdown(natureDropdown, natureOptions, natureSelected, natureInput);
        setupDropdown(
            documentDropdown,
            documentOptions,
            documentSelected,
            documentInput,
        );
    });
</script>



<script id="file-upload-script">
    document.addEventListener("DOMContentLoaded", function() {
        function setupFileUpload(inputId, fileNameId) {
            const input = document.getElementById(inputId);
            const fileName = document.getElementById(fileNameId);
            const uploadArea = input.closest(".file-upload-area");
            input.addEventListener("change", function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    if (file.size > 10 * 1024 * 1024) {
                        alert("File size must be less than 10MB");
                        this.value = "";
                        fileName.classList.add("hidden");
                        return;
                    }
                    fileName.textContent = `Selected: ${file.name}`;
                    fileName.classList.remove("hidden");
                }
            });
            uploadArea.addEventListener("dragover", function(e) {
                e.preventDefault();
                this.classList.add("dragover");
            });
            uploadArea.addEventListener("dragleave", function(e) {
                e.preventDefault();
                this.classList.remove("dragover");
            });
            uploadArea.addEventListener("drop", function(e) {
                e.preventDefault();
                this.classList.remove("dragover");
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    input.files = files;
                    const event = new Event("change", {
                        bubbles: true
                    });
                    input.dispatchEvent(event);
                }
            });
        }
        setupFileUpload("idUpload", "idFileName");
        setupFileUpload("paymentProof", "paymentFileName");
    });
</script>

<script id="privacy-toggle-script">
    document.addEventListener("DOMContentLoaded", function() {
        const privacyToggle = document.getElementById("privacyToggle");
        const privacyContent = document.getElementById("privacyContent");
        const privacyArrow = document.getElementById("privacyArrow");
        privacyToggle.addEventListener("click", function() {
            privacyContent.classList.toggle("hidden");
            privacyArrow.classList.toggle("rotate-90");
        });
    });
</script>

<script id="form-functionality-script">
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("certificationForm");
        const submitBtn = document.getElementById("submitBtn");
        const captchaDisplay = document.getElementById("captchaDisplay");
        const captchaInput = document.getElementById("captchaInput");
        const refreshCaptcha = document.getElementById("refreshCaptcha");
        const privacyConsent = document.getElementById("privacy_Consent");
        let currentCaptcha = "";
        privacyConsent.addEventListener("click", function() {
            const isChecked = this.checked;
            if (isChecked) {
                this.setAttribute("aria-checked", "true");
            } else {
                this.setAttribute("aria-checked", "false");
            }
            checkFormValidity();
        });
        privacyConsent.addEventListener("keypress", function(e) {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                this.checked = !this.checked;
                const event = new Event("click");
                this.dispatchEvent(event);
            }
        });

        function generateCaptcha() {
            const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
            let result = "";
            for (let i = 0; i < 6; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            currentCaptcha = result;
            captchaDisplay.textContent = result;
        }

        function checkFormValidity() {
            const requiredFields = form.querySelectorAll("[required]");
            let allValid = true;
            requiredFields.forEach((field) => {
                if (
                    !field.value.trim() ||
                    (field.type === "checkbox" && !field.checked) ||
                    (field.type === "radio" &&
                        !form.querySelector(`input[name="${field.name}"]:checked`))
                ) {
                    allValid = false;
                }
            });
            const captchaValid = captchaInput.value.toUpperCase() === currentCaptcha;
            if (captchaValid) {
                captchaInput.classList.add("border-green-500");
                captchaInput.classList.remove("border-red-500");
            } else {
                captchaInput.classList.add("border-red-500");
                captchaInput.classList.remove("border-green-500");
            }
            const privacyChecked = privacyConsent.checked;
            if (captchaValid && privacyChecked) {
                submitBtn.disabled = false;
                submitBtn.classList.remove("bg-gray-400", "cursor-not-allowed");
                submitBtn.classList.add("bg-primary", "hover:bg-blue-700");
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add("bg-gray-400", "cursor-not-allowed");
                submitBtn.classList.remove("bg-primary", "hover:bg-blue-700");
            }
        }
        generateCaptcha();
        refreshCaptcha.addEventListener("click", function() {
            generateCaptcha();
            captchaInput.value = "";
            checkFormValidity();
        });
        form.addEventListener("input", checkFormValidity);
        form.addEventListener("change", checkFormValidity);
        captchaInput.addEventListener("input", checkFormValidity);
        privacyConsent.addEventListener("change", checkFormValidity);
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            if (!submitBtn.disabled) {
                alert(
                    "Your case certification request has been submitted successfully. You will receive a confirmation email at certifications@osg.gov.ph shortly.",
                );
                form.reset();
                generateCaptcha();
                checkFormValidity();
            }
        });
        document.getElementById("clearForm").addEventListener("click", function() {
            if (confirm("Are you sure you want to clear all form data?")) {
                form.reset();
                generateCaptcha();
                checkFormValidity();
                document.getElementById("idFileName").classList.add("hidden");
                document.getElementById("paymentFileName").classList.add("hidden");
            }
        });
    });
</script>