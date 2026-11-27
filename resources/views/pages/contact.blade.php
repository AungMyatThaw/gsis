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

            <div class="flex flex-col gap-5">

                {{-- Office Address --}}
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center w-10 h-10 shrink-0 rounded-lg border border-base-content">
                        <img src="{{ asset('assets/icons/home.svg') }}"
                            class="w-5 h-5"
                            alt="Location">
                    </div>

                    <div>
                        <h2 class="font-semibold">Office Address</h2>
                        <p class="text-sm text-base-content/70">
                            No. 123, Ko Nyein Maung Road, Yangon, Myanmar
                        </p>
                    </div>
                </div>

                {{-- Phone --}}
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center w-10 h-10 shrink-0 rounded-lg border border-base-content">
                        <img src="{{ asset('assets/icons/phone.svg') }}"
                            class="w-5 h-5"
                            alt="Phone">
                    </div>

                    <div>
                        <h2 class="font-semibold">Phone Number</h2>
                        <p class="text-sm text-base-content/70">
                            +95 9 123 456 789
                        </p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="flex items-start gap-3">
                    <div class="flex items-center justify-center w-10 h-10 shrink-0 rounded-lg border border-base-content">
                        <img src="{{ asset('assets/icons/mail.svg') }}"
                            class="w-5 h-5"
                            alt="Email">
                    </div>

                    <div>
                        <h2 class="font-semibold">Email Address</h2>
                        <p class="text-sm text-base-content/70">
                            info@example.com
                        </p>
                    </div>
                </div>


            </div>

            {{-- Divider + working hours --}}
            <div class="divider my-4"></div>
            <p class="text-sm">Working Hours: Mon – Fri, 9:00 AM – 5:00 PM</p>

        </div>

        {{-- Right: map --}}
        <div class="rounded-xl overflow-hidden border border-base-300 min-h-[320px]">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d543725.0705940532!2d128.0238614!3d26.6673572!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x36f2fd866f5ea365%3A0x6d966918794f0ce8!2sNanbu%20County%2C%20Nanchong%2C%20Sichuan%2C%20China!5e1!3m2!1sen!2snl!4v1795763196293!5m2!1sen!2snl"
                class="w-full h-full min-h-[320px] border-0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>

    </div>

</div>

@endsection