@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<div class="container mx-auto p-8">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- Left: contact info --}}
        <div class="flex flex-col">

            <h1 class="text-4xl font-bold mb-2">Contact Us</h1>
            <p class="text-base-content/70 mb-6">
                Get in touch with us directly via phone, email, or visit our office.
            </p>

            <div class="flex flex-col gap-3">

                {{-- Office Address --}}
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center w-10 h-10 shrink-0 rounded-lg border border-base-content">
                        <i class="ti ti-map-pin"></i>
                    </div>

                    <div>
                        <h2 class="font-semibold">Office Address</h2>
                        <p class="text-sm text-base-content/70">
                            No.43, Aung Chan Tha (2) Street, Aung Myay Tha Si Housing, Kamayut Township, Yangon.
                        </p>
                    </div>
                </div>

                {{-- Phone --}}
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center w-10 h-10 shrink-0 rounded-lg border border-base-content">
                        <i class="ti ti-phone"></i>
                    </div>

                    <div>
                        <h2 class="font-semibold">Phone Number</h2>
                        <p class="text-sm text-base-content/70">
                            09786738115, 09771098582
                        </p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center w-10 h-10 shrink-0 rounded-lg border border-base-content">
                        <i class="ti ti-mail"></i>
                    </div>

                    <div>
                        <h2 class="font-semibold">Email Address</h2>
                        <p class="text-sm text-base-content/70">
                            gsis@globalstarsis.com, hr@globalstarsis.com
                        </p>
                    </div>
                </div>
                <div class="divider p-0 m-0"></div>
                
                {{-- Application Form --}}
                <div class="flex items-center justify-center gap-3">
                    <span>If you want to apply for waiting application list:</span>

                    <a href="https://docs.google.com/forms/d/e/1FAIpQLSfcynJP7aF9HBBY5Ldtmkomd316Hupmjz43hHQjCpSrQHGcdw/viewform" class="btn btn-secondary whitespace-nowrap">
                        Book Here >>>
                    </a>
                </div>


            </div>

            {{-- Divider + working hours --}}
            <div class="divider my-2"></div>
            <div class="flex flex-col md:flex-row justify-center items-center p-0 m-0 gap-5">
                
                <p class="text-sm">Working Hours: Mon – Fri, 9:00 AM – 5:00 PM</p>
                
            </div>
        </div>

        {{-- Right: map --}}
        <div class="rounded-xl overflow-hidden border border-base-300 min-h-[320px]">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d348142.114780858!2d96.01676559540176!3d16.83907673074682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1949e223e196b%3A0x56fbd271f8080bb4!2sYangon%2C%20Myanmar%20(Burma)!5e1!3m2!1sen!2snl!4v1795770680970!5m2!1sen!2snl"
                class="w-full h-full min-h-[320px] border-0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>



    </div>

</div>

@endsection