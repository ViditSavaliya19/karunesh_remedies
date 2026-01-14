<?php
/**
 * Contact Us Page - Karunesh Remedies
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-cyan-600 to-cyan-700 text-white py-20 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="<?php echo ASSETS_URL; ?>/images/page_title_bg.jpg" alt="" class="w-full h-full object-cover">
        </div>
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-cyan-600/90 to-cyan-700/85 z-10"></div>
        
        <!-- Content -->
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-4">Contact Us</h1>
            <p class="text-xl text-cyan-100">Get in touch with our team for inquiries and quotes</p>
        </div>
    </section>
    
    <!-- Contact Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <!-- Phone -->
                <div class="text-center p-8 bg-slate-50 rounded-lg">
                    <div class="text-4xl mb-4">📞</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Phone</h3>
                    <p class="text-slate-600">
                        <a href="tel:+91XXXXXXXXXX" class="hover:text-blue-600">+91-XXXXX-XXXXX</a>
                    </p>
                </div>
                
                <!-- Email -->
                <div class="text-center p-8 bg-slate-50 rounded-lg">
                    <div class="text-4xl mb-4">📧</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Email</h3>
                    <p class="text-slate-600">
                        <a href="mailto:info@karuneshremedies.in" class="hover:text-blue-600">info@karuneshremedies.in</a>
                    </p>
                </div>
                
                <!-- Address -->
                <div class="text-center p-8 bg-slate-50 rounded-lg">
                    <div class="text-4xl mb-4">📍</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Address</h3>
                    <p class="text-slate-600">
                        Your Company Address<br>
                        City, State - PIN<br>
                        India
                    </p>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="max-w-2xl mx-auto bg-slate-50 p-8 rounded-lg">
                <h2 class="text-2xl font-bold text-slate-900 mb-6">Send us a Message</h2>
                <form action="<?php echo BASE_URL; ?>/forms/contact-submit.php" method="POST" class="space-y-6">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-slate-900 font-bold mb-2">Full Name *</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600">
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-slate-900 font-bold mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600">
                    </div>
                    
                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-slate-900 font-bold mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600">
                    </div>
                    
                    <!-- Company -->
                    <div>
                        <label for="company" class="block text-slate-900 font-bold mb-2">Company Name</label>
                        <input type="text" id="company" name="company" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600">
                    </div>
                    
                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-slate-900 font-bold mb-2">Subject *</label>
                        <select id="subject" name="subject" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600">
                            <option value="">Select Subject</option>
                            <option value="quote">Request Quote</option>
                            <option value="sample">Request Sample</option>
                            <option value="partnership">Partnership Inquiry</option>
                            <option value="support">Technical Support</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-slate-900 font-bold mb-2">Message *</label>
                        <textarea id="message" name="message" rows="6" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600"></textarea>
                    </div>
                    
                    <!-- Submit -->
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
