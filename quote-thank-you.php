<?php include 'header.php'; ?>

<!-- Thank You Page -->
<section class="py-16 bg-cover bg-center bg-no-repeat" style="background-image: url('assets/standard-sliding-doors.jpg');">
    <div class="bg-amc-blue bg-opacity-75 py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center">
                <h1 class="text-4xl font-bold text-white mb-4">Quote Request Received</h1>
                <div class="w-20 h-1 bg-amc-green mb-6"></div>
                <nav class="text-sm text-gray-300">
                    <ol class="flex space-x-2">
                        <li><a href="index.php" class="hover:text-amc-green transition duration-300">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li><a href="quote.php" class="hover:text-amc-green transition duration-300">Get a Quote</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-amc-green">Thank You</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Thank You Content -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-amc-green rounded-full mb-6">
                <i class="fas fa-check text-3xl text-white"></i>
            </div>
            
            <h2 class="text-3xl font-bold text-amc-blue mb-4">Your Quote Request Was Successful!</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mb-8"></div>
            
            <p class="text-lg text-gray-600 mb-8">
                Thank you for requesting a quote from Awjah Automatic Doors. We have received your request and our team is already working on preparing a customized quote for your project.
            </p>
            
            <div class="bg-amc-light-gray p-6 rounded-lg mb-10">
                <h3 class="text-xl font-semibold text-amc-blue mb-4">What Happens Next?</h3>
                <ol class="text-left space-y-4 max-w-xl mx-auto">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-amc-blue rounded-full flex items-center justify-center text-white mr-3">1</div>
                        <div>
                            <p class="text-gray-700">Our sales team will review your project requirements within 24 hours (during business days).</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-amc-blue rounded-full flex items-center justify-center text-white mr-3">2</div>
                        <div>
                            <p class="text-gray-700">A sales representative will contact you to discuss your project in detail and clarify any questions.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-amc-blue rounded-full flex items-center justify-center text-white mr-3">3</div>
                        <div>
                            <p class="text-gray-700">We'll prepare a detailed quote that includes product specifications, installation details, and pricing.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-amc-blue rounded-full flex items-center justify-center text-white mr-3">4</div>
                        <div>
                            <p class="text-gray-700">You'll receive your personalized quote by email, followed by a call to discuss the details.</p>
                        </div>
                    </li>
                </ol>
            </div>
            
            <div class="bg-white border border-gray-200 p-6 rounded-lg shadow-sm mb-10">
                <h3 class="text-xl font-semibold text-amc-blue mb-3">Need Immediate Assistance?</h3>
                <p class="text-gray-600 mb-4">If your project is urgent or you have immediate questions, don't hesitate to contact us directly:</p>
                <div class="flex flex-col md:flex-row justify-center gap-4 md:gap-8">
                    <a href="tel:+966557309891" class="inline-flex items-center text-amc-blue hover:text-amc-green transition duration-300">
                        <i class="fas fa-phone-alt mr-2"></i> +966 55 7309 891
                    </a>
                    <a href="mailto:m.sales@amc-doors.com" class="inline-flex items-center text-amc-blue hover:text-amc-green transition duration-300">
                        <i class="fas fa-envelope mr-2"></i> m.sales@amc-doors.com
                    </a>
                </div>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4">
                <a href="products.php" class="bg-amc-blue hover:bg-amc-green text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    <i class="fas fa-door-open mr-2"></i> Explore Our Products
                </a>
                <a href="index.php" class="bg-white border-2 border-amc-blue hover:bg-amc-blue text-amc-blue hover:text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    <i class="fas fa-home mr-2"></i> Return to Homepage
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="py-16 bg-amc-light-gray">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-amc-blue">Popular Door Solutions</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mt-4 mb-6"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">While you wait for your quote, you might be interested in exploring our most popular door solutions.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Product 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-lg hover:-translate-y-1">
                <img src="assets/automatic-sliding-doors.jpg" alt="Automatic Sliding Doors" class="w-full h-56 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-amc-blue mb-2">Automatic Sliding Doors</h3>
                    <p class="text-gray-600 mb-4">Elegant, space-saving solutions perfect for high-traffic commercial entrances.</p>
                    <a href="products.php#sliding-doors" class="text-amc-green hover:text-amc-blue inline-flex items-center font-medium transition duration-300">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-lg hover:-translate-y-1">
                <img src="assets/high-speed-doors.jpg" alt="High Speed Doors" class="w-full h-56 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-amc-blue mb-2">High Speed Doors</h3>
                    <p class="text-gray-600 mb-4">Rapid-action doors designed for environments that require frequent access and climate control.</p>
                    <a href="products.php#high-speed-doors" class="text-amc-green hover:text-amc-blue inline-flex items-center font-medium transition duration-300">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-lg hover:-translate-y-1">
                <img src="assets/security-gates.jpg" alt="Security Gates" class="w-full h-56 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-amc-blue mb-2">Security Gates</h3>
                    <p class="text-gray-600 mb-4">Robust security solutions for commercial and industrial properties requiring controlled access.</p>
                    <a href="products.php#security-gates" class="text-amc-green hover:text-amc-blue inline-flex items-center font-medium transition duration-300">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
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
                <h2 class="text-3xl font-bold mb-4">Need Additional Services?</h2>
                <p class="text-lg">We offer comprehensive door solutions including installation, maintenance, and repair.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="services.php" class="bg-white hover:bg-amc-blue text-amc-green hover:text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    Our Services <i class="fas fa-tools ml-2"></i>
                </a>
                <a href="contact.php" class="bg-amc-blue hover:bg-white text-white hover:text-amc-blue font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    Contact Us <i class="fas fa-envelope ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>