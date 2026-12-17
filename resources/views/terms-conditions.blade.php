@extends('layouts.main')

@section('title', 'Terms & Conditions — FIN Express | Terms of Shipping Service')
@section('meta_description', 'FIN Express Terms and Conditions governing customs clearance, unacceptable shipments, volumetric billing, payment terms, shipping liability, claims, and governing law.')

@php
    $sections = [
        [
            'id' => 'customs-export-import',
            'number' => '01',
            'title' => 'Customs, Export, and Import',
            'clauses' => [
                [
                    'text' => 'FIN Express is authorized to act on behalf of the Shipper to facilitate the shipment, including to:',
                    'subitems' => [
                        'Complete any documents, amend product or service codes, and pay any duties or taxes required under applicable laws and regulations.',
                        'Act as the Shipper’s forwarding agent for customs and export control purposes, and as the Receiver solely for the purpose of appointing a customs broker to perform customs clearance and entry of the goods; and',
                        'Redirect the Shipment to the Receiver’s import broker or to another address upon the request of any party whom FIN Express, in its reasonable opinion, believes to be authorized.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'unacceptable-shipments',
            'number' => '02',
            'title' => 'Unacceptable Shipments',
            'clauses' => [
                [
                    'text' => 'The Shipper agrees that its Shipment is fit for carriage, and that it is deemed unacceptable if:',
                    'subitems' => [
                        'It is classified as hazardous material, dangerous goods, or prohibited or restricted articles by IATA (International Air Transport Association), ICAO (International Civil Aviation Organization), any relevant government authority, or other relevant organization;',
                        'No customs declaration is made when required by applicable customs regulations; or',
                        'FIN Express decides that it cannot carry an item safely or legally (such items include, but are not limited to: animals, gold/bullion, currency, bearer form negotiable instruments, precious metals and stones, firearms, parts thereof and ammunition, human remains, pornography, and illegal narcotics/drugs).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'shipments-undeliverable-goods',
            'number' => '03',
            'title' => 'Shipments & Undeliverable Goods',
            'clauses' => [
                [
                    'text' => 'Deliveries are not made to PO Boxes or postal codes; shipments are delivered to the Receiver’s address or a central receiving area (they need not be received personally by the named Receiver).',
                ],
                [
                    'text' => 'If a shipment is refused, unpaid, deemed unacceptable or undervalued, or the Receiver cannot be found, FIN Express will endeavor to return it. If this fails, the shipment may be released, destroyed, or sold without any legal liability, and the proceeds of sale will be applied to cover the related charges (the balance will be returned to the Shipper).',
                ],
            ],
        ],
        [
            'id' => 'inspection',
            'number' => '04',
            'title' => 'Inspection',
            'clauses' => [
                [
                    'text' => 'FIN Express reserves the right to open and inspect any shipment if necessary without prior notice to the Shipper.',
                ],
            ],
        ],
        [
            'id' => 'shipping-charges-billing',
            'number' => '05',
            'title' => 'Shipping Charges & Billing',
            'clauses' => [
                [
                    'text' => 'Shipping charges are calculated based on actual weight or volumetric weight, using the following formulas:',
                    'subitems' => [
                        'Air: (Length × Width × Height in cm) ÷ 5,000',
                        'Land: (Length × Width × Height in cm) ÷ 4,000',
                    ],
                ],
                [
                    'text' => 'The FIN Express team reserves the right to re-weigh and re-measure shipments to ensure data accuracy, and the higher weight will be used as the basis for calculating the weight of the goods.',
                ],
                [
                    'text' => 'The Shipper shall pay or reimburse FIN Express for all shipping charges, storage charges, duties, and taxes owed for services provided by FIN Express or incurred by FIN Express on behalf of the Shipper, the Receiver, or any third party, as well as all claims, damages, fines, and expenses arising if a shipment is deemed unacceptable for carriage as described in Section 2 (Unacceptable Shipments).',
                ],
            ],
        ],
        [
            'id' => 'billing-options',
            'number' => '06',
            'title' => 'Billing Options',
            'clauses' => [
                [
                    'text' => 'The amount billed includes, but is not limited to, shipping charges, duties, and taxes where applicable. Unless otherwise restricted at origin or destination, FIN Express offers the following options for the paying party:',
                    'subitems' => [
                        'Sender (Shipper) – The Sender pays all shipping charges.',
                        'Recipient (Receiver) – The Recipient pays all shipping charges.',
                        'Third Party: Must hold a FIN Express account and state the account name and code.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'payment',
            'number' => '07',
            'title' => 'Payment',
            'clauses' => [
                [
                    'text' => 'Unless paid in advance, invoices must be settled no later than seven (7) days after receipt of the invoice (or as agreed in writing).',
                ],
                [
                    'text' => 'If the Receiver or Third Party fails to pay, or FIN Express is unable to recover taxes/duties already paid, the Shipper shall settle them upon demand.',
                ],
                [
                    'text' => 'Late payments are subject to interest of 3% per month on the total outstanding amount.',
                ],
            ],
        ],
        [
            'id' => 'fin-express-liability',
            'number' => '08',
            'title' => 'FIN Express’s Liability',
            'clauses' => [
                [
                    'text' => 'FIN Express contracts with the Shipper on the basis that FIN Express’s liability is strictly limited to direct loss only and to the per-kilogram limit. All other types of loss or damage are excluded (including but not limited to lost profits, income, interest, or future business), whether such loss or damage is special or indirect, and even if the risk of such loss or damage was brought to the attention of FIN Express before or after acceptance of the shipment, since special risks can be insured by the Shipper.',
                ],
                [
                    'text' => 'For multimodal shipments, the loss is deemed to have occurred during air carriage unless proven otherwise.',
                ],
                [
                    'text' => 'The maximum limit of compensation is the actual cash value, not exceeding the greater of IDR 1,000,000 or IDR 20,000/kg (air), and IDR 10,000/kg (land), with a maximum of one final claim per shipment, the settlement of which constitutes full and final settlement of all loss or damage in connection therewith.',
                ],
                [
                    'text' => 'If this limit is considered insufficient, the Shipper must make a special declaration of value and arrange its own insurance; otherwise, the Shipper bears all risk.',
                ],
            ],
        ],
        [
            'id' => 'claim-time-limit',
            'number' => '09',
            'title' => 'Claim Time Limit',
            'clauses' => [
                [
                    'text' => 'All claims must be submitted in writing to FIN Express within a maximum of fourteen (14) days from the date the shipment is received by FIN Express. If a claim is not submitted within the agreed time limit, FIN Express is released from all liability.',
                ],
            ],
        ],
        [
            'id' => 'shipment-insurance',
            'number' => '10',
            'title' => 'Shipment Insurance',
            'clauses' => [
                [
                    'text' => 'Insurance covering the actual cash value for physical loss/damage is available if the Shipper completes the insurance section on the waybill (or automated system) and pays the premium. The insurance does not cover indirect loss or loss resulting from delay.',
                ],
            ],
        ],
        [
            'id' => 'delivery-delays',
            'number' => '11',
            'title' => 'Delivery Delays',
            'clauses' => [
                [
                    'text' => 'FIN Express will make every reasonable effort to deliver shipments according to the FIN Express regular schedule (“Antre” Service), but that schedule is not guaranteed and does not form part of the contract. FIN Express is not liable for any damage or loss caused by delay.',
                ],
            ],
        ],
        [
            'id' => 'circumstances-beyond-control',
            'number' => '12',
            'title' => 'Circumstances Beyond FIN Express’s Control',
            'clauses' => [
                [
                    'text' => 'FIN Express is not liable for loss resulting from conditions beyond its control, including natural disasters (Act of God), force majeure (Force Majeure, such as war, aircraft accidents, or embargoes), the inherent nature/defects of the goods, riots, the acts of outside parties (Shipper, Receiver, customs/government), strikes, and electrical/magnetic damage to data or electronic/photographic recordings.',
                ],
            ],
        ],
        [
            'id' => 'warsaw-convention',
            'number' => '13',
            'title' => 'Warsaw Convention',
            'clauses' => [
                [
                    'text' => 'If a Shipment is carried by air and involves an ultimate destination or a stop in a country other than the country of departure, the Warsaw Convention, if applicable, shall govern and exempt FIN Express’s liability for loss or damage.',
                ],
            ],
        ],
        [
            'id' => 'shipper-warranties-indemnity',
            'number' => '14',
            'title' => 'Shipper’s Warranties and Indemnity',
            'clauses' => [
                [
                    'text' => 'The Shipper shall indemnify and hold FIN Express harmless against claims arising from any violation of law or non-compliance with the following warranties:',
                    'subitems' => [
                        'The information provided is complete and accurate, and complies with all customs, import, and export rules.',
                        'The shipment is prepared in secure premises by reliable staff, protected against unauthorized interference, and securely marked, addressed, and packaged.',
                        'The waybill has been signed by the Shipper’s authorized representative, and these terms and conditions constitute binding and enforceable obligations of the Shipper.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'shipment-routing',
            'number' => '15',
            'title' => 'Shipment Routing',
            'clauses' => [
                [
                    'text' => 'The Shipper agrees to all routing and rerouting, including the possibility that the shipment may be carried via intermediate stopping places.',
                ],
            ],
        ],
        [
            'id' => 'governing-law',
            'number' => '16',
            'title' => 'Governing Law',
            'clauses' => [
                [
                    'text' => 'Any dispute arising under or in any way connected with these Terms and Conditions shall, for the benefit of FIN Express, be subject to the non-exclusive jurisdiction of the courts of, and governed by the law of, the country of origin of the shipment, and the Shipper irrevocably submits to such jurisdiction, unless contrary to applicable law.',
                ],
            ],
        ],
        [
            'id' => 'severability',
            'number' => '17',
            'title' => 'Severability',
            'clauses' => [
                [
                    'text' => 'The invalidity of any one provision shall not affect the enforceability of the other provisions in this document.',
                ],
            ],
        ],
    ];
@endphp

@section('content')
    <!-- Page Header / Hero Banner -->
    <section class="relative overflow-hidden bg-fin-navy text-white py-20 lg:py-24">
        <div class="absolute inset-0 bg-cover bg-center opacity-25"
             style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-fin-navy-dark via-fin-navy/90 to-fin-red/40"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <nav class="flex items-center gap-2 text-xs sm:text-sm font-medium text-slate-300 mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <span class="text-white font-semibold">Terms &amp; Conditions</span>
            </nav>

            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-bold uppercase tracking-widest text-slate-100 mb-4">
                Terms of Shipping Service
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">FIN Express Terms and Conditions</h1>
            <p class="mt-4 text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                Governing terms for all local, domestic, and international shipments handled by FIN Express — covering customs authorization, volumetric billing, liability limits, claims, and service provisions.
            </p>
        </div>
    </section>

    <!-- Terms Content with Quick Navigation -->
    <section class="relative py-16 lg:py-20 bg-fin-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Quick Contents Sidebar (Desktop) -->
                <aside class="lg:col-span-4 lg:sticky lg:top-28 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
                        <span class="w-1.5 h-5 rounded-full bg-fin-red"></span>
                        <h2 class="text-sm font-extrabold uppercase tracking-wider text-fin-navy">Sections Overview</h2>
                    </div>

                    <nav aria-label="Terms and Conditions Sections" class="mt-4 space-y-1 max-h-[65vh] overflow-y-auto pr-1">
                        @foreach ($sections as $section)
                            <a href="#{{ $section['id'] }}"
                               class="group flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 hover:bg-fin-surface hover:text-fin-navy transition-colors">
                                <span class="w-6 h-6 rounded-lg bg-fin-navy/10 text-fin-navy group-hover:bg-fin-red group-hover:text-white text-[11px] font-bold flex items-center justify-center shrink-0 transition-colors">
                                    {{ $section['number'] }}
                                </span>
                                <span class="truncate">{{ $section['title'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </aside>

                <!-- Main Clauses -->
                <div class="lg:col-span-8 space-y-5">
                    @foreach ($sections as $section)
                        <article id="{{ $section['id'] }}"
                                 class="scroll-mt-28 reveal bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 hover:border-fin-navy/25 transition-colors">
                            <div class="flex items-start gap-4 pb-4 border-b border-slate-100">
                                <span class="w-9 h-9 rounded-xl bg-fin-navy text-white text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs">
                                    {{ $section['number'] }}
                                </span>
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-widest text-fin-red">Section {{ (int) $section['number'] }}</span>
                                    <h2 class="text-lg sm:text-xl font-extrabold text-fin-navy leading-snug">
                                        {{ $section['title'] }}
                                    </h2>
                                </div>
                            </div>

                            <div class="mt-5 space-y-4 text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                                @foreach ($section['clauses'] as $clause)
                                    <div class="space-y-3">
                                        <p class="text-fin-charcoal/90">{{ $clause['text'] }}</p>

                                        @if (! empty($clause['subitems']))
                                            <ul class="space-y-2 pl-4 sm:pl-5 border-l-2 border-fin-red/25">
                                                @foreach ($clause['subitems'] as $subitem)
                                                    <li class="flex items-start gap-2.5">
                                                        <span class="mt-2 w-1.5 h-1.5 rounded-full bg-fin-red shrink-0"></span>
                                                        <span>{{ $subitem }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Section -->
    <section class="py-16 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-fin-navy text-white p-8 sm:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8 shadow-xl shadow-fin-navy/15">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-red-300">Customer Assistance</span>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold">Questions About Our Shipping Terms or Insurance?</h2>
                    <p class="mt-3 text-sm sm:text-base text-slate-200 leading-relaxed">
                        Contact our customer support team for special declarations of value, corporate billing accounts, or international customs documentation guidance.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-fin-red text-white text-sm font-bold hover:bg-fin-red-dark transition-colors shadow-lg shadow-fin-red/30">
                        <span>Contact FIN Express</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('services') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 border border-white/20 text-white text-sm font-bold hover:bg-white/20 transition-colors">
                        <span>View Services</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
