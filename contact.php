<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="py-16 bg-cover bg-center bg-no-repeat" style="background-image: url('assets/standard-sliding-doors.jpg');">
    <div class="bg-amc-blue bg-opacity-75 py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center">
                <h1 class="text-4xl font-bold text-white mb-4">Contact Awjah Automatic Doors</h1>
                <div class="w-20 h-1 bg-amc-green mb-6"></div>
                <nav class="text-sm text-gray-300">
                    <ol class="flex space-x-2">
                        <li><a href="index.php" class="hover:text-amc-green transition duration-300">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-amc-green">Contact Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Contact Info -->
            <div class="lg:col-span-1">
                <h2 class="text-3xl font-bold text-amc-blue mb-4">Get In Touch</h2>
                <div class="w-20 h-1 bg-amc-green mb-6"></div>
                <p class="text-gray-600 mb-8">We're here to answer any questions you may have about our door solutions. Reach out to us and we'll respond as soon as we can.</p>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-12 h-12 bg-amc-blue rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-amc-blue mb-1">Our Address</h3>
                            <p class="text-gray-600">Post Box No. 1131 Riyadh 713</p>
                            <p class="text-gray-600">Kingdom of Saudi Arabia</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-12 h-12 bg-amc-blue rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-amc-blue mb-1">Phone Number</h3>
                            <p class="text-gray-600">+966 55 7309 891</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-12 h-12 bg-amc-blue rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-amc-blue mb-1">Email Address</h3>
                            <p class="text-gray-600">m.sales@amc-doors.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-12 h-12 bg-amc-blue rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-amc-blue mb-1">Business Hours</h3>
                            <p class="text-gray-600">Sunday - Thursday: 8:00 AM - 5:00 PM</p>
                            <p class="text-gray-600">Friday - Saturday: Closed</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-amc-blue mb-4">Connect With Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-amc-blue rounded-full flex items-center justify-center text-white hover:bg-amc-green transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-amc-blue rounded-full flex items-center justify-center text-white hover:bg-amc-green transition duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-amc-blue rounded-full flex items-center justify-center text-white hover:bg-amc-green transition duration-300">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-amc-blue rounded-full flex items-center justify-center text-white hover:bg-amc-green transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form (Updated) -->
            <div class="lg:col-span-2">
                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <h2 class="text-2xl font-bold text-amc-blue mb-6">Send Us a Message</h2>
                    
                    <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                            <p class="font-bold">Message Not Sent</p>
                            <p>There was a problem sending your message. Please try again or contact us directly by phone.</p>
                        </div>
                    <?php endif; ?>
                    
                    <form action="process-contact.php" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-gray-700 font-medium mb-2">Full Name</label>
                                <input type="text" id="name" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                            </div>
                            <div>
                                <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                                <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-gray-700 font-medium mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent">
                            </div>
                            <div>
                                <label for="subject" class="block text-gray-700 font-medium mb-2">Subject</label>
                                <select id="subject" name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent">
                                    <option value="">Select a subject</option>
                                    <option value="quote">Request a Quote</option>
                                    <option value="installation">Installation Services</option>
                                    <option value="maintenance">Maintenance Services</option>
                                    <option value="repair">Repair Services</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-gray-700 font-medium mb-2">Your Message</label>
                            <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amc-green focus:border-transparent" required></textarea>
                        </div>
                        
                        <div class="flex items-start">
                            <input type="checkbox" id="consent" name="consent" class="mt-1 mr-2" required>
                            <label for="consent" class="text-gray-600 text-sm">I agree that my submitted data is being collected and stored. For details on our privacy practices, please see our <a href="#" class="text-amc-blue hover:text-amc-green">Privacy Policy</a>.</label>
                        </div>
                        
                        <div>
                            <button type="submit" class="bg-amc-green hover:bg-amc-blue text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                                Send Message <i class="fas fa-paper-plane ml-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-amc-light-gray">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-amc-blue">Our Location</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mt-4 mb-6"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">Visit our office to discuss your door solution needs in person.</p>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow-lg">
            <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3624.8051686889306!2d46.69040071500108!3d24.703750684128232!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDQyJzEzLjUiTiA0NsKwNDEnMzIuMCJF!5e0!3m2!1sen!2ssa!4v1651047854316!5m2!1sen!2ssa" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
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

<!-- FAQ Section -->
<section class="py-16 bg-amc-light-gray">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-amc-blue">Frequently Asked Questions</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mt-4 mb-6"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">Find answers to common questions about our products and services.</p>
        </div>
        
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- FAQ Item 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-button w-full px-6 py-4 text-left font-semibold text-amc-blue flex justify-between items-center">
                    <span>What types of doors do you offer?</span>
                    <i class="fas fa-plus text-amc-green"></i>
                </button>
                <div class="faq-content px-6 py-4 bg-gray-50 hidden">
                    <p class="text-gray-600">We offer a comprehensive range of door solutions including automatic sliding doors, high-speed doors, security gates, fire-rated doors, and various specialized door systems for residential, commercial, and industrial applications.</p>
                </div>
            </div>
            
            <!-- FAQ Item 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-button w-full px-6 py-4 text-left font-semibold text-amc-blue flex justify-between items-center">
                    <span>Do you provide installation services?</span>
                    <i class="fas fa-plus text-amc-green"></i>
                </button>
                <div class="faq-content px-6 py-4 bg-gray-50 hidden">
                    <p class="text-gray-600">Yes, we provide professional installation services for all our door products. Our team of skilled technicians ensures proper installation according to manufacturer specifications and safety standards.</p>
                </div>
            </div>
            
            <!-- FAQ Item 3 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-button w-full px-6 py-4 text-left font-semibold text-amc-blue flex justify-between items-center">
                    <span>What maintenance services do you offer?</span>
                    <i class="fas fa-plus text-amc-green"></i>
                </button>
                <div class="faq-content px-6 py-4 bg-gray-50 hidden">
                    <p class="text-gray-600">We offer comprehensive maintenance programs for all types of door systems. Our maintenance services include regular inspections, lubrication, adjustment, component checking, and safety testing to ensure optimal performance and extend the life of your doors.</p>
                </div>
            </div>
            
            <!-- FAQ Item 4 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-button w-full px-6 py-4 text-left font-semibold text-amc-blue flex justify-between items-center">
                    <span>How quickly can you respond to emergency repair calls?</span>
                    <i class="fas fa-plus text-amc-green"></i>
                </button>
                <div class="faq-content px-6 py-4 bg-gray-50 hidden">
                    <p class="text-gray-600">For emergency repairs, we aim to have a technician on-site within 6-8 hours of your call. Our emergency repair service is available to ensure your door systems are restored to proper working condition as quickly as possible.</p>
                </div>
            </div>
            
            <!-- FAQ Item 5 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-button w-full px-6 py-4 text-left font-semibold text-amc-blue flex justify-between items-center">
                    <span>Do you offer warranties on your products?</span>
                    <i class="fas fa-plus text-amc-green"></i>
                </button>
                <div class="faq-content px-6 py-4 bg-gray-50 hidden">
                    <p class="text-gray-600">Yes, all our door products come with manufacturer warranties. Additionally, we provide warranties on our installation and repair services. The specific warranty terms vary depending on the product and service, and our team will be happy to provide detailed information upon request.</p>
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
                <h2 class="text-3xl font-bold mb-4">Ready to Start Your Project?</h2>
                <p class="text-lg">Contact us today for a free consultation and quote on your door requirements.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="quote.php" class="bg-white hover:bg-amc-blue text-amc-green hover:text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    Get a Free Quote <i class="fas fa-file-alt ml-2"></i>
                </a>
                <a href="tel:+966557309891" class="bg-amc-blue hover:bg-white text-white hover:text-amc-blue font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    Call Us Now <i class="fas fa-phone-alt ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const faqButtons = document.querySelectorAll('.faq-button');
        
        faqButtons.forEach(button => {
            button.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const icon = this.querySelector('i');
                
                // Toggle the current FAQ item
                content.classList.toggle('hidden');
                icon.classList.toggle('fa-plus');
                icon.classList.toggle('fa-minus');
                
                // Close other FAQ items
                faqButtons.forEach(otherButton => {
                    if (otherButton !== button) {
                        const otherContent = otherButton.nextElementSibling;
                        const otherIcon = otherButton.querySelector('i');
                        
                        otherContent.classList.add('hidden');
                        otherIcon.classList.remove('fa-minus');
                        otherIcon.classList.add('fa-plus');
                    }
                });
            });
        });
    });
</script>

<?php include 'footer.php'; ?>