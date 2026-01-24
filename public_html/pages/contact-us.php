<?php
/**
 * Contact Us Page - Karunesh Remedies
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-brand-primary to-brand-dark text-white py-20 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="<?php echo ASSETS_URL; ?>/images/page_title_bg.jpg" alt="" class="w-full h-full object-cover">
        </div>
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 z-10" style="background: linear-gradient(135deg, rgba(132, 204, 22, 0.75) 0%, rgba(34, 197, 94, 0.75) 25%, rgba(20, 184, 166, 0.8) 50%, rgba(6, 182, 212, 0.85) 75%, rgba(15, 118, 110, 0.9) 100%);"></div>
        
        <!-- Content -->
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight">Contact Karunesh Remedies for Pharmaceutical API Manufacturing & Supply</h1>
            <p class="text-lg md:text-xl text-brand-light">Let's Connect & Grow Together</p>
        </div>
    </section>
    
    <!-- Contact Options -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-slate-900 mb-4">Get in Touch</h2>
                <p class="text-lg text-slate-600">Connect with our team across our facilities. We're here to support your pharmaceutical needs.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- International Inquiries -->
                <div class="bg-white rounded-xl p-8 border border-slate-200 hover:shadow-lg transition">
                    <div class="flex items-start gap-4 mb-6">
                        <img src="<?php echo ASSETS_URL; ?>/images/factory.webp" alt="Factory" class="w-16 h-16 object-contain">
                        <div>
                            <h3 class="text-2xl font-bold text-slate-900">International Inquiries</h3>
                            <p class="text-slate-600">Global Markets</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="font-semibold text-slate-900 mb-2">For API:</p>
                            <a href="mailto:info@karuneshremedies.com" class="text-brand-primary hover:text-brand-dark transition">info@karuneshremedies.com</a>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 mb-2">For Intermediates & Speciality Fine Chemicals:</p>
                            <a href="mailto:kremedies@gmail.com" class="text-brand-primary hover:text-brand-dark transition">kremedies@gmail.com</a>
                        </div>
                    </div>
                </div>
                
                <!-- Domestic Sale -->
                <div class="bg-white rounded-xl p-8 border border-slate-200 hover:shadow-lg transition">
                    <div class="flex items-start gap-4 mb-6">
                        <img src="<?php echo ASSETS_URL; ?>/images/factory.webp" alt="Factory" class="w-16 h-16 object-contain">
                        <div>
                            <h3 class="text-2xl font-bold text-slate-900">Domestic Sale</h3>
                            <p class="text-slate-600">India Market</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="font-semibold text-slate-900 mb-2">For API:</p>
                            <a href="mailto:info@karuneshremedies.com" class="text-brand-primary hover:text-brand-dark transition">info@karuneshremedies.com</a>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 mb-2">For Intermediates & Speciality Fine Chemicals:</p>
                            <a href="mailto:kremedies@gmail.com" class="text-brand-primary hover:text-brand-dark transition">kremedies@gmail.com</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Visit Our Facility -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Visit Our Facility</h2>
            
            <div class="bg-white rounded-xl p-8 border border-slate-200">
                <!-- Address -->
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Karunesh Remedies</h3>
                    <div class="flex items-start gap-4">
                        <svg class="w-6 h-6 text-brand-primary mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-slate-900">Address</p>
                            <p class="text-slate-700 text-sm leading-relaxed">Plot No. 417/2, 417/1/A, 417/1/B, Phase-II, GIDC Estate, Panoli. Tal: Ankleshwar, Dist: Bharuch, Panoli - 394116, Gujarat, India</p>
                        </div>
                    </div>
                </div>
                
                <!-- Map -->
                <div class="bg-slate-100 rounded-lg h-96 overflow-hidden">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.5!2d72.9925646!3d21.5667929!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be03b33ffffffff%3A0x6c80344b5e65d3b2!2sKarunesh%20Remedies!5e0!3m2!1sen!2sin!4v1234567890!5m2!1sen!2sin" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="rounded-lg">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Key Personnel & Contact Details -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Contact Details & Key Personnel</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Contact Details -->
                <div class="bg-gradient-to-br from-brand-primary/10 to-brand-primary/5 rounded-xl p-8 border-l-4 border-brand-primary">
                    <h3 class="text-2xl font-bold text-slate-900 mb-6">General Contact</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <svg class="w-5 h-5 text-brand-primary mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-slate-900 mb-1">Email</p>
                                <div class="space-y-1">
                                    <a href="mailto:info@karuneshremedies.com" class="text-brand-primary hover:text-brand-dark transition block text-sm">info@karuneshremedies.com</a>
                                    <a href="mailto:kremedies@gmail.com" class="text-brand-primary hover:text-brand-dark transition block text-sm">kremedies@gmail.com</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <svg class="w-5 h-5 text-brand-primary mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.92 7.02C17.45 6.18 16.51 5.6 15.5 5.6c-.41 0-.82.1-1.2.29L9.79 8.5c-.15.15-.35.22-.57.22-.4 0-.76-.16-.99-.43l-.29-.29c-.19-.19-.5-.19-.69 0l-2.2 2.2c-.19.19-.19.5 0 .69l.29.29c.27.27.43.63.43.99 0 .22-.07.42-.22.57l-2.88 4.51c-.19.38-.29.79-.29 1.2 0 1.01.58 1.95 1.42 2.42.49.28 1.04.42 1.6.42 1.13 0 2.2-.44 3-1.25l2.2-2.2c.19-.19.19-.5 0-.69l-.29-.29c-.27-.27-.43-.63-.43-.99 0-.22.07-.42.22-.57l4.51 2.88c.38.19.79.29 1.2.29 1.01 0 1.95-.58 2.42-1.42.28-.49.42-1.04.42-1.6 0-1.13-.44-2.2-1.25-3"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-slate-900 mb-1">Head Office</p>
                                <p class="text-slate-700 text-sm">Plot No. 417/2, 417/1/A, 417/1/B,<br>Phase-II, GIDC Estate, Panoli<br>Tal: Ankleshwar, Dist: Bharuch<br>Panoli - 394116, Gujarat, India</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Key Personnel -->
                <div class="bg-gradient-to-br from-teal-500/10 to-teal-500/5 rounded-xl p-8 border-l-4 border-teal-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-6">Key Personnel</h3>
                    
                    <div class="space-y-6">
                        <div class="bg-white rounded-lg p-5">
                            <h4 class="font-bold text-slate-900 mb-3">Mr. Pankaj B. Mangroliya</h4>
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.92 7.02C17.45 6.18 16.51 5.6 15.5 5.6c-.41 0-.82.1-1.2.29L9.79 8.5c-.15.15-.35.22-.57.22-.4 0-.76-.16-.99-.43l-.29-.29c-.19-.19-.5-.19-.69 0l-2.2 2.2c-.19.19-.19.5 0 .69l.29.29c.27.27.43.63.43.99 0 .22-.07.42-.22.57l-2.88 4.51c-.19.38-.29.79-.29 1.2 0 1.01.58 1.95 1.42 2.42.49.28 1.04.42 1.6.42 1.13 0 2.2-.44 3-1.25l2.2-2.2c.19-.19.19-.5 0-.69l-.29-.29c-.27-.27-.43-.63-.43-.99 0-.22.07-.42.22-.57l4.51 2.88c.38.19.79.29 1.2.29 1.01 0 1.95-.58 2.42-1.42.28-.49.42-1.04.42-1.6 0-1.13-.44-2.2-1.25-3"/>
                                    </svg>
                                    <a href="tel:+919825425370" class="text-brand-primary hover:text-brand-dark transition text-sm">+91 98254 25370</a>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 mb-3">Marketing department</h4>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.92 7.02C17.45 6.18 16.51 5.6 15.5 5.6c-.41 0-.82.1-1.2.29L9.79 8.5c-.15.15-.35.22-.57.22-.4 0-.76-.16-.99-.43l-.29-.29c-.19-.19-.5-.19-.69 0l-2.2 2.2c-.19.19-.19.5 0 .69l.29.29c.27.27.43.63.43.99 0 .22-.07.42-.22.57l-2.88 4.51c-.19.38-.29.79-.29 1.2 0 1.01.58 1.95 1.42 2.42.49.28 1.04.42 1.6.42 1.13 0 2.2-.44 3-1.25l2.2-2.2c.19-.19.19-.5 0-.69l-.29-.29c-.27-.27-.43-.63-.43-.99 0-.22.07-.42.22-.57l4.51 2.88c.38.19.79.29 1.2.29 1.01 0 1.95-.58 2.42-1.42.28-.49.42-1.04.42-1.6 0-1.13-.44-2.2-1.25-3"/>
                                        </svg>
                                        <a href="tel:+919099882662" class="text-brand-primary hover:text-brand-dark transition text-sm">+91 9099882662</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
    
    <!-- Contact Form -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Get in Touch</h2>
            
            <div class="max-w-2xl mx-auto">
                <!-- Contact Us Form -->
                <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-8 border border-slate-200">
                    <h3 class="text-2xl font-bold text-slate-900 mb-6">Send us a Message</h3>
                    <form action="<?php echo BASE_URL; ?>/forms/contact-submit.php" method="POST" class="space-y-4">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div>
                            <label for="name" class="block text-slate-900 font-semibold mb-2 text-sm">Name *</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary/20 transition">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-slate-900 font-semibold mb-2 text-sm">Email *</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary/20 transition">
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-slate-900 font-semibold mb-2 text-sm">Phone</label>
                            <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary/20 transition">
                        </div>
                        
                        <div>
                            <label for="company" class="block text-slate-900 font-semibold mb-2 text-sm">Company</label>
                            <input type="text" id="company" name="company" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary/20 transition">
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-slate-900 font-semibold mb-2 text-sm">Inquiry Type *</label>
                            <select id="subject" name="subject" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary/20 transition">
                                <option value="">Select Inquiry Type</option>
                                <option value="api-quote">API Quote Request</option>
                                <option value="intermediate-quote">Intermediate Quote Request</option>
                                <option value="partnership">Partnership Inquiry</option>
                                <option value="technical">Technical Support</option>
                                <option value="sample">Sample Request</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-slate-900 font-semibold mb-2 text-sm">Message *</label>
                            <textarea id="message" name="message" rows="4" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary/20 transition"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-brand-primary text-white font-bold py-3 rounded-lg hover:bg-brand-dark transition">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
