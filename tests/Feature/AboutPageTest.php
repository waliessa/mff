<?php

test('about page renders successfully with 200 status code', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('Shaping the Future of Young Minds');
});

test('about-us redirects to about page', function () {
    $response = $this->get('/about-us');

    $response->assertRedirect('/about');
});

test('about page renders breadcrumb with white home and orange introduction', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('Home');
    $response->assertSee('Introduction');
    $response->assertSee('text-[#EF7F2E]', false);
    $response->assertSee('text-white', false);
    $response->assertSee('Shaping the Future of Young Minds');
});

test('about page renders introduction section with stats and badges', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('INTRODUCTION');
    $response->assertSee('About Mehnaz Fatima Foundation (MFF)');
    $response->assertSee('<h3 class="text-2xl sm:text-3xl lg:text-3xl font-extrabold text-slate-900', false);
    $response->assertSee('Over 25 years');
    $response->assertSee('750+ Educated');
    $response->assertSee('State-of-the-Art');
    $response->assertSee('Rehabilitation Centre');
    $response->assertSee('about-intro-classroom.png');
});

test('about page renders our story and journey section with milestone timeline', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('OUR STORY / JOURNEY');
    $response->assertSee('From a Small Montessori to a Regional Movement');
    $response->assertSee('<h3 class="text-2xl sm:text-3xl lg:text-3xl font-extrabold text-slate-900', false);
    $response->assertSee('1998');
    $response->assertSee('MFEWO');
    $response->assertSee('2000s');
    $response->assertSee('2010–17');
    $response->assertSee('2017');
    $response->assertSee('Today');
    $response->assertSee('about-story-history.png');
});

test('about page renders vision mission and core values section', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('Vision, Mission & Core Value');
    $response->assertSee('Vision');
    $response->assertSee('Mission');
    $response->assertSee('Core Values');
    $response->assertSee('Respect & Dignity');
    $response->assertSee('Neurodiversity & Inclusion');
});

test('about page renders our history interactive stepper', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('OUR HISTORY');
    $response->assertSee('our story');
    $response->assertSee('activeYear');
    $response->assertSee('milestones');
});

test('about page renders achievements and accreditations cards', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('OUR ACHIEVEMENTS & ACCREDITATIONS');
    $response->assertSee('Securities & Exchange Commission of Pakistan (SECP)');
    $response->assertSee('Pakistan Centre for Philanthropy (PCP)');
    $response->assertSee('Economic Affairs Division (EAD)');
    $response->assertSee('Pakistan Montessori Association (PMA)');
    $response->assertSee('Provincial Forum for Inclusive Education (GB)');
    $response->assertSee('Aga Khan University Education Board (AKU-EB)');
    $response->assertSee('accreditation-secp.png');
    $response->assertSee('accreditation-pcp.png');
    $response->assertSee('accreditation-ead.png');
    $response->assertSee('accreditation-pma.png');
    $response->assertSee('accreditation-pfie.png');
    $response->assertSee('accreditation-aku-eb.png');
});

test('about page renders cta section matching brand theme without blue accents', function () {
    $response = $this->get('/about');

    $response->assertOk();
    $response->assertSee('Transforming Lives Through Education');
    $response->assertSee('Learn more');
    $response->assertSee('Contact Us');
    $response->assertSee('from-[#EF7F2E]', false);
    $response->assertSee('to-[#2AAC59]', false);
    $response->assertDontSee('bg-blue-600');
    $response->assertDontSee('#2563EB');
});
