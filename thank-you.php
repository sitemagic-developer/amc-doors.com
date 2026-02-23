<?php include 'header.php'; ?>

<!-- Thank You Page -->
<section class="py-16 bg-cover bg-center bg-no-repeat" style="background-image: url('assets/standard-sliding-doors.jpg');">
    <div class="bg-amc-blue bg-opacity-75 py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center">
                <h1 class="text-4xl font-bold text-white mb-4">Thank You!</h1>
                <div class="w-20 h-1 bg-amc-green mb-6"></div>
                <nav class="text-sm text-gray-300">
                    <ol class="flex space-x-2">
                        <li><a href="index.php" class="hover:text-amc-green transition duration-300">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li><a href="contact.php" class="hover:text-amc-green transition duration-300">Contact Us</a></li>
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
            
            <h2 class="text-3xl font-bold text-amc-blue mb-4">Message Sent Successfully!</h2>
            <div class="w-20 h-1 bg-amc-green mx-auto mb-8"></div>
            
            <p class="text-lg text-gray-600 mb-8">
                Thank you for contacting Awjah Automatic Doors. We have received your message and will get back to you as soon as possible. A member of our team will contact you within 24 hours during business days.
            </p>
            
            <div class="bg-amc-light-gray p-6 rounded-lg mb-10">
                <h3 class="text-xl font-semibold text-amc-blue mb-4">What Happens Next?</h3>
                <ol class="text-left space-y-4 max-w-xl mx-auto">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-amc-blue rounded-full flex items-center justify-center text-white mr-3">1</div>
                        <div>
                            <p class="text-gray-700">Our team will review your inquiry and prepare the information you need.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-amc-blue rounded-full flex items-center justify-center text-white mr-3">2</div>
                        <div>
                            <p class="text-gray-700">A specialist from the relevant department will contact you to discuss your requirements in detail.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-amc-blue rounded-full flex items-center justify-center text-white mr-3">3</div>
                        <div>
                            <p class="text-gray-700">We'll provide you with tailored solutions, quotations, or answers to your questions as needed.</p>
                        </div>
                    </li>
                </ol>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4">
                <a href="index.php" class="bg-amc-blue hover:bg-amc-green text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    <i class="fas fa-home mr-2"></i> Return to Homepage
                </a>
                <a href="products.php" class="bg-white border-2 border-amc-blue hover:bg-amc-blue text-amc-blue hover:text-white font-medium py-3 px-6 rounded-md transition duration-300 inline-flex items-center">
                    <i class="fas fa-door-open mr-2"></i> Explore Our Products
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Contact Info -->
<section class="py-12 bg-amc-light-gray">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-2xl font-bold text-amc-blue">Need Immediate Assistance?</h2>
            <div class="w-16 h-1 bg-amc-green mx-auto mt-3 mb-4"></div>
            <p class="text-gray-600">You can also reach us through these channels</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="w-14 h-14 bg-amc-blue rounded-full flex items-center justify-center text-white mx-auto mb-4">
                    <i class="fas fa-phone-alt text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-amc-blue mb-2">Call Us</h3>
                <p class="text-gray-600 mb-3">We're available during business hours</p>
                <a href="tel:+966557309891" class="text-amc-green hover:text-amc-blue font-medium transition duration-300">
                    +966 55 7309 891
                </a>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="w-14 h-14 bg-amc-blue rounded-full flex items-center justify-center text-white mx-auto mb-4">
                    <i class="fas fa-envelope text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-amc-blue mb-2">Email Us</h3>
                <p class="text-gray-600 mb-3">Send us your inquiries anytime</p>
                <a href="mailto:m.sales@amc-doors.com" class="text-amc-green hover:text-amc-blue font-medium transition duration-300">
                    m.sales@amc-doors.com
                </a>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="w-14 h-14 bg-amc-blue rounded-full flex items-center justify-center text-white mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-amc-blue mb-2">Visit Us</h3>
                <p class="text-gray-600 mb-3">Our office in Riyadh</p>
                <p class="text-gray-700">Post Box No. 1131 Riyadh 713<br>Kingdom of Saudi Arabia</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>