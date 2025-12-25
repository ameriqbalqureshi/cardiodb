<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patient Database - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        @include('layouts.navigation')

        <!-- Header -->
        <div class="bg-slate-800 pt-32 pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-600 rounded-full mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
                    Patient Database Management
                </h1>
                <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                    Coming Soon: A comprehensive solution for cardiac surgeons to manage patient surgery records
                </p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            
            <!-- Overview Section -->
            <div class="bg-white rounded-xl shadow-md p-8 mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Revolutionizing Surgical Record Management</h2>
                <p class="text-lg text-gray-700 leading-relaxed mb-4">
                    We are excited to announce our upcoming Patient Database Management System, specifically designed for cardiac surgeons and their teams. This powerful tool will streamline the way you document, track, and manage patient surgical records, ensuring better patient outcomes and seamless clinical workflows.
                </p>
                <p class="text-lg text-gray-700 leading-relaxed">
                    Our platform will provide a secure, intuitive, and comprehensive solution that meets the unique needs of cardiovascular surgery practices, from pre-operative assessments to post-operative follow-ups.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Key Features</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mb-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Complete Patient Records</h4>
                        <p class="text-gray-600">
                            Maintain comprehensive patient profiles including medical history, pre-operative assessments, surgical procedures, and post-operative care details in one secure location.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-center w-12 h-12 bg-green-100 rounded-lg mb-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Surgery Documentation</h4>
                        <p class="text-gray-600">
                            Document every surgical procedure with detailed operative notes, surgical techniques, implants used, complications, and outcomes with structured templates.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-center w-12 h-12 bg-purple-100 rounded-lg mb-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">HIPAA Compliant Security</h4>
                        <p class="text-gray-600">
                            Enterprise-grade security with encrypted data storage, role-based access control, and complete audit trails to ensure patient privacy and regulatory compliance.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-center w-12 h-12 bg-yellow-100 rounded-lg mb-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Analytics & Reporting</h4>
                        <p class="text-gray-600">
                            Generate comprehensive reports on surgical outcomes, track success rates, analyze complication patterns, and measure performance metrics for quality improvement.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-center w-12 h-12 bg-red-100 rounded-lg mb-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Follow-up Management</h4>
                        <p class="text-gray-600">
                            Schedule and track post-operative appointments, monitor recovery progress, document follow-up examinations, and maintain long-term patient relationships.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-lg mb-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Team Collaboration</h4>
                        <p class="text-gray-600">
                            Enable seamless collaboration between surgeons, anesthesiologists, nurses, and other healthcare professionals with shared access and communication tools.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Benefits Section -->
            <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-xl p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Why Choose Our Platform?</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center w-8 h-8 bg-indigo-600 rounded-full text-white font-bold">✓</div>
                        </div>
                        <div class="ml-4">
                            <h5 class="font-semibold text-gray-900 mb-1">Designed by Cardiac Surgeons</h5>
                            <p class="text-gray-700">Built with input from experienced cardiac surgeons who understand the specific needs of cardiovascular surgery documentation.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center w-8 h-8 bg-indigo-600 rounded-full text-white font-bold">✓</div>
                        </div>
                        <div class="ml-4">
                            <h5 class="font-semibold text-gray-900 mb-1">Mobile Access</h5>
                            <p class="text-gray-700">Access patient records and document surgeries from anywhere using your smartphone or tablet, even during rounds.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center w-8 h-8 bg-indigo-600 rounded-full text-white font-bold">✓</div>
                        </div>
                        <div class="ml-4">
                            <h5 class="font-semibold text-gray-900 mb-1">Integration Ready</h5>
                            <p class="text-gray-700">Seamlessly integrates with existing hospital information systems, PACS, and laboratory systems for comprehensive care.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center w-8 h-8 bg-indigo-600 rounded-full text-white font-bold">✓</div>
                        </div>
                        <div class="ml-4">
                            <h5 class="font-semibold text-gray-900 mb-1">Continuous Updates</h5>
                            <p class="text-gray-700">Regular updates with new features, templates, and improvements based on user feedback and evolving medical practices.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="bg-white rounded-xl shadow-md p-8 text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Be Among the First to Experience It</h3>
                <p class="text-lg text-gray-700 mb-6 max-w-2xl mx-auto">
                    We are currently in the development phase and will be launching soon. Join our waiting list to get early access and exclusive benefits.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('contact.index') }}" class="px-8 py-4 bg-indigo-600 text-white text-lg font-semibold rounded-lg hover:bg-indigo-700 transform hover:scale-105 transition shadow-lg">
                        Express Your Interest
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-gray-100 text-gray-900 text-lg font-semibold rounded-lg hover:bg-gray-200 transform hover:scale-105 transition">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-gray-100 text-gray-900 text-lg font-semibold rounded-lg hover:bg-gray-200 transform hover:scale-105 transition">
                            Create Free Account
                        </a>
                    @endauth
                </div>
            </div>

        </div>
    </div>
</body>
</html>
