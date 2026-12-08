@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
    <x-web.page-hero
        :badge="$hero['badge']"
        :title="$hero['title']"
        :description="$hero['description']"
        :image="$hero['image']" />

    <section class="mx-auto max-w-6xl px-6 py-16 lg:px-8 lg:py-24">
        <div class="grid gap-12 lg:grid-cols-2">
            <div>
                <h2 class="text-3xl font-bold text-black">{{ $info['title'] }}</h2>
                <p class="mt-3 max-w-md text-[15px] text-black">{{ $info['description'] }}</p>

                <div class="mt-8 space-y-4">
                    <x-web.contact-card :label="$info['label_address']" icon="map-pin">
                        {{ $company['address'] }}
                    </x-web.contact-card>

                    <x-web.contact-card :label="$info['label_phone']" icon="phone">
                        {{ $company['phone'] }}
                        <x-slot name="action">
                            <a href="https://wa.me/{{ $company['whatsapp'] }}" target="_blank" rel="noopener"
                               class="rounded-lg bg-whatsapp px-3 py-1 text-sm font-bold text-white hover:opacity-90">{{ $info['chat_button'] }}</a>
                        </x-slot>
                    </x-web.contact-card>

                    <x-web.contact-card :label="$info['label_email']" icon="envelope">
                        <a href="mailto:{{ $company['email'] }}" class="underline">{{ $company['email'] }}</a>
                    </x-web.contact-card>

                    <x-web.contact-card :label="$info['label_hours']" icon="clock">
                        {{ $company['hours'] }}
                        @if ($company['hours_note'])
                            <span class="mt-1 block text-xs font-normal text-gray-500">{{ $company['hours_note'] }}</span>
                        @endif
                    </x-web.contact-card>
                </div>

                <div class="mt-6">
                    <x-web.map-card :href="'https://www.google.com/maps/search/?api=1&query='.rawurlencode($company['address'])"
                                    :label="$info['map_label']" :image="$info['map_image']" />
                </div>
            </div>

            <div id="formulir" class="self-start rounded-[18px] bg-gray-100 p-6 sm:p-8 lg:sticky lg:top-24">
                <p class="text-xs font-bold uppercase text-navy">{{ $form['kicker'] }}</p>
                <h3 class="mt-1 text-lg font-bold text-navy">{{ $form['title'] }}</h3>
                <p class="mt-2 text-xs text-navy">{{ $form['description'] }}</p>

                <form method="POST" action="{{ route('inquiries.store') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                    @csrf

                    <div class="hidden" aria-hidden="true">
                        <input type="text" name="company_url" tabindex="-1" autocomplete="off">
                    </div>

                    <x-ui.input name="name" label="Nama Lengkap / Instansi" placeholder="Contoh: Nanda Vitria / RSUD Batur" :value="old('name')" required />
                    <x-ui.input name="email" type="email" label="Alamat Email" placeholder="nama@instansi.com" :value="old('email')" required />
                    <x-ui.input name="phone" type="tel" label="Nomor Telepon / WhatsApp" placeholder="08xxxxxxxxxx" :value="old('phone')" required />
                    <x-ui.input name="subject" label="Sektor / Subjek Kebutuhan" placeholder="Contoh: Pengadaan alat Lab" :value="old('subject')" required />

                    <div class="sm:col-span-2">
                        <x-ui.textarea name="message" label="Rincian Kebutuhan & Spesifikasi" rows="5"
                                       placeholder="Jelaskan spesifikasi komoditas, estimasi kuantitas volume, lokasi tujuan serah terima, dan tenggat waktu pelaksanaan..."
                                       :value="old('message')" required />
                    </div>

                    <x-ui.button type="submit" variant="navy" size="lg" class="sm:col-span-2">
                        {{ $form['button'] }}
                    </x-ui.button>

                    <p class="text-center text-xs text-navy sm:col-span-2">{{ $form['note'] }}</p>
                </form>
            </div>
        </div>
    </section>
@endsection