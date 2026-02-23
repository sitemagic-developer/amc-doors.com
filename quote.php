<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="py-16 bg-cover bg-center bg-no-repeat" style="background-image: url('assets/standard-sliding-doors.jpg');">
    <div class="bg-amc-blue bg-opacity-75 py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center">
                <h1 class="text-4xl font-bold text-white mb-4">Request a Quote</h1>
                <div class="w-20 h-1 bg-amc-green mb-6"></div>
                <nav class="text-sm text-gray-300">
                    <ol class="flex space-x-2">
                        <li><a href="index.php" class="hover:text-amc-green transition duration-300">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-amc-green">Get a Quote</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Quote Introduction -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-amc-blue mb-4">Get Your Personalized Quote</h2>
                <div class="w-20 h-1 bg-amc-green mb-6"></div>
                <p class="text-gray-600 mb-6">Thank you for your interest in our door solutions. Please fill out the form with your project details, and our team will provide you with a customized quote tailored to your specific requirements.</p>
                
                <p class="text-gray-600 mb-6">We strive to deliver accurate, competitive pricing for all our products and services. A member of our team will contact you within 24 hours of receiving your request to discuss your project in detail.</p>
                
                <div class="bg-amc-light-gray p-6 rounded-lg mb-6">
                    <h3 class="text-xl font-semibold text-amc-blue mb-3">Why Request a Quote From Us?</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-amc-green mt-1 mr-3"></i>
                            <span class="text-gray-700">Detailed, transparent pricing</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-amc-green mt-1 mr-3"></i>
                            <span class="text-gray-700">Customized solutions for your specific needs</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-amc-green mt-1 mr-3"></i>
                            <span class="text-gray-700">Expert consultation and recommendations</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-amc-green mt-1 mr-3"></i>
                            <span class="text-gray-700">No obligation to purchase</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-amc-green mt-1 mr-3"></i>
                            <span class="text-gray-700">Quick response time</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div>
                <img src="assets/quote-service.jpg" alt="Personalized Quote Service" class="rounded-lg shadow-lg w-full">
            </div>
        </div>
    </div>
</section>

<!-- Quote Form -->
<section class="py-16 bg-amc-light-gray">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-amc-blue">Quote Request Form</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mt-4 mb-6"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">Please provide as much detail as possible to help us prepare an accurate quote for your project.</p>
        </div>
        
        <!-- Quote Form (Updated) -->
        <div class="max-w-5xl mx-auto bg-white p-8 rounded-lg shadow-lg">
            <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p class="font-bold">Quote Request Not Sent</p>
                    <p>There was a problem sending your quote request. Please try again or contact us directly by phone.</p>
                </div>
            <?php endif; ?>
            
            <form action="process-quote.php" method="POST" class="space-y-6">
                <!-- Personal Information -->
                <div>
                    <h3 class="text-xl font-semibold text-amc-blue mb-4">Contact Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-gray-700 font-medium mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                        </div>
                        <div>
                            <label for="company" class="block text-gray-700 font-medium mb-2">Company Name</label>
                            <input type="text" id="company" name="company" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label for="email" class="block text-gray-700 font-medium mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                        </div>
                        <div>
                            <label for="phone" class="block text-gray-700 font-medium mb-2">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                        </div>
                    </div>
                </div>
                
                <!-- Project Information -->
                <div class="pt-6 border-t border-gray-200">
                    <h3 class="text-xl font-semibold text-amc-blue mb-4">Project Details</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="project-type" class="block text-gray-700 font-medium mb-2">Project Type *</label>
                            <select id="project-type" name="project-type" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                                <option value="">Select Project Type</option>
                                <option value="new-installation">New Installation</option>
                                <option value="replacement">Replacement</option>
                                <option value="upgrade">Upgrade Existing</option>
                                <option value="maintenance">Maintenance Contract</option>
                                <option value="repair">Repair Service</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="property-type" class="block text-gray-700 font-medium mb-2">Property Type *</label>
                            <select id="property-type" name="property-type" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                                <option value="">Select Property Type</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="residential">Residential</option>
                                <option value="retail">Retail</option>
                                <option value="institutional">Institutional</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <label for="product-interest" class="block text-gray-700 font-medium mb-2">Product of Interest *</label>
                        <select id="product-interest" name="product-interest" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                            <option value="">Select Product Type</option>
                            <option value="automatic-sliding">Automatic Sliding Doors</option>
                            <option value="high-speed">High Speed Doors</option>
                            <option value="security-gates">Security Gates</option>
                            <option value="fire-rated">Fire Rated Doors</option>
                            <option value="loading-tech">Loading Technology</option>
                            <option value="manual-doors">Manual Doors</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mt-6">
                        <label for="timeline" class="block text-gray-700 font-medium mb-2">Project Timeline</label>
                        <select id="timeline" name="timeline" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent">
                            <option value="">Select Timeline</option>
                            <option value="immediate">Immediate (Within 1 Week)</option>
                            <option value="1-month">Within 1 Month</option>
                            <option value="3-months">Within 3 Months</option>
                            <option value="future">Future Project (3+ Months)</option>
                        </select>
                    </div>
                    
                    <div class="mt-6">
                        <label for="project-description" class="block text-gray-700 font-medium mb-2">Project Description *</label>
                        <textarea id="project-description" name="project-description" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" placeholder="Please describe your project requirements, dimensions, specific features needed, and any other details that would help us prepare an accurate quote." required></textarea>
                    </div>
                </div>
                
                <!-- Budget Information -->
                <div class="pt-6 border-t border-gray-200">
                    <h3 class="text-xl font-semibold text-amc-blue mb-4">Budget Information</h3>
                    
                    <div>
                        <label for="budget-range" class="block text-gray-700 font-medium mb-2">Budget Range</label>
                        <select id="budget-range" name="budget-range" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent">
                            <option value="">Select Budget Range</option>
                            <option value="under-5000">Under 5,000 SAR</option>
                            <option value="5000-10000">5,000 - 10,000 SAR</option>
                            <option value="10000-25000">10,000 - 25,000 SAR</option>
                            <option value="25000-50000">25,000 - 50,000 SAR</option>
                            <option value="50000-100000">50,000 - 100,000 SAR</option>
                            <option value="over-100000">Over 100,000 SAR</option>
                        </select>
                    </div>
                </div>
                
                <!-- Additional Information -->
                <div class="pt-6 border-t border-gray-200">
                    <h3 class="text-xl font-semibold text-amc-blue mb-4">Additional Information</h3>
                    
                    <div>
                        <label for="how-heard" class="block text-gray-700 font-medium mb-2">How did you hear about us?</label>
                        <select id="how-heard" name="how-heard" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent">
                            <option value="">Select an option</option>
                            <option value="search">Internet Search</option>
                            <option value="referral">Referral</option>
                            <option value="social-media">Social Media</option>
                            <option value="advertisement">Advertisement</option>
                            <option value="existing-customer">Existing Customer</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mt-6">
                        <label for="additional-comments" class="block text-gray-700 font-medium mb-2">Additional Comments</label>
                        <textarea id="additional-comments" name="additional-comments" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" placeholder="Any additional information you'd like to share about your project"></textarea>
                    </div>
                </div>
                
                <!-- Privacy Consent -->
                <div class="pt-6 border-t border-gray-200">
                    <div class="flex items-start">
                        <input type="checkbox" id="consent" name="consent" class="mt-1 mr-2" required>
                        <label for="consent" class="text-gray-600 text-sm">I agree that my submitted data is being collected and stored for the purpose of providing a quote. For details on our privacy practices, please see our <a href="#" class="text-amc-blue hover:text-amc-green">Privacy Policy</a>.</label>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit" class="bg-amc-green hover:bg-amc-blue text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                        Submit Quote Request <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Resources Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-amc-blue">Company Resources</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mt-4 mb-6"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">Access our digital resources to learn more about our products and services.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- QR Code Container -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <div class="flex flex-col items-center">
                    <div class="mb-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-amc-blue rounded-full mb-4">
                            <i class="fas fa-qrcode text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-amc-blue text-center">Scan Our QR Code</h3>
                        <div class="w-12 h-1 bg-amc-green mt-3 mb-4 mx-auto"></div>
                    </div>
                    <div class="bg-white p-4 border-2 border-amc-blue rounded-lg shadow-sm mb-6">
                        <img src="assets/company-qr.jpg" alt="AWJAH QR Code" class="w-48 h-48 mx-auto">
                    </div>
                    <p class="text-gray-600 text-center max-w-sm">
                        Scan our QR code with your smartphone camera to instantly access our digital catalog and latest product information.
                    </p>
                    <div class="mt-6 flex space-x-4">
                        <a href="assets/company-qr.jpg" class="inline-flex items-center text-amc-blue hover:text-amc-green transition duration-300">
                            <i class="fas fa-download mr-2"></i> Download QR Code
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Brochure Container -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <div class="flex flex-col items-center">
                    <div class="mb-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-amc-blue rounded-full mb-4">
                            <i class="fas fa-book-open text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-amc-blue text-center">Download Our Brochure</h3>
                        <div class="w-12 h-1 bg-amc-green mt-3 mb-4 mx-auto"></div>
                    </div>
                    <div class="bg-amc-light-gray p-6 rounded-lg shadow-inner mb-6 w-full max-w-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 mr-4">
                                <i class="far fa-file-pdf text-6xl text-amc-blue"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-amc-blue mb-1">AWJAH Product Catalog</h4>
                                <p class="text-gray-600 text-sm mb-2">Complete overview of our door solutions</p>
                                <p class="text-gray-500 text-xs">PDF • 4.5 MB</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 text-center max-w-sm">
                        Our comprehensive brochure provides detailed information about our complete range of automatic door solutions, technical specifications, and service offerings.
                    </p>
                    <div class="mt-6">
                        <a href="assets/AWJAH-Product-Catalog.pdf" class="inline-flex items-center bg-amc-green hover:bg-amc-blue text-white font-medium py-3 px-6 rounded-md transition duration-300">
                            <i class="fas fa-download mr-2"></i> Download Brochure
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-16 bg-amc-blue text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold">What Our Clients Say</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mt-4 mb-6"></div>
            <p class="text-gray-300 max-w-2xl mx-auto">See what our satisfied clients have to say about working with us.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white bg-opacity-10 p-6 rounded-lg border border-amc-green hover:bg-opacity-20 transition duration-300">
                <div class="flex justify-center mb-4">
                    <div class="text-amc-green">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 italic">"The quote process was straightforward and transparent. Awjah provided detailed information about the products and services, which helped us make an informed decision. Their prices were competitive and the value for money was excellent."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-amc-green rounded-full flex items-center justify-center text-white font-bold mr-4">AK</div>
                    <div>
                        <h4 class="font-semibold">Ahmed Khalid</h4>
                        <p class="text-sm text-gray-400">Facility Manager, Riyadh</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white bg-opacity-10 p-6 rounded-lg border border-amc-green hover:bg-opacity-20 transition duration-300">
                <div class="flex justify-center mb-4">
                    <div class="text-amc-green">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 italic">"I was impressed by how quickly Awjah responded to our quote request. Their representative was knowledgeable and took the time to understand our specific requirements. The quote was comprehensive and included all the details we needed."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-amc-green rounded-full flex items-center justify-center text-white font-bold mr-4">SA</div>
                    <div>
                        <h4 class="font-semibold">Sara Al-Qahtani</h4>
                        <p class="text-sm text-gray-400">Property Manager, Jeddah</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-white bg-opacity-10 p-6 rounded-lg border border-amc-green hover:bg-opacity-20 transition duration-300">
                <div class="flex justify-center mb-4">
                    <div class="text-amc-green">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 italic">"The quote we received from Awjah was not only competitive but also included options that we hadn't considered. Their expertise in recommending the right door solutions for our specific needs saved us time and money in the long run."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-amc-green rounded-full flex items-center justify-center text-white font-bold mr-4">MF</div>
                    <div>
                        <h4 class="font-semibold">Mohammed Faraj</h4>
                        <p class="text-sm text-gray-400">Logistics Manager, Dammam</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-12 bg-amc-green">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row items-center justify-between">
            <div class="text-white mb-8 lg:mb-0">
                <h2 class="text-3xl font-bold mb-4">Have Questions About Your Quote?</h2>
                <p class="text-lg">Contact our team directly for assistance with your quote request.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="contact.php" class="bg-white hover:bg-amc-blue text-amc-green hover:text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    Contact Us <i class="fas fa-envelope ml-2"></i>
                </a>
                <a href="tel:+966557309891" class="bg-amc-blue hover:bg-white text-white hover:text-amc-blue font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    Call Us Now <i class="fas fa-phone-alt ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>