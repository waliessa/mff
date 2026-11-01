<?php

test('homepage renders successfully with public components and without admin links', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Fatima Foundation');
    $response->assertDontSee('Bootstrap 5 Demo');
    $response->assertDontSee('Filament Admin Access');
    $response->assertDontSee('Dashboard');
    $response->assertDontSee('Super Administrator');
    $response->assertDontSee('View all programs');
});

test('homepage renders our impact section with slate background and 6 metric cards', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Our Impact');
    $response->assertSee('bg-slate-50', false);
    $response->assertSee('Students Served');
    $response->assertSee('500+');
    $response->assertSee('Graduates');
    $response->assertSee('250+');
    $response->assertSee('Special Needs');
    $response->assertSee('50+');
    $response->assertSee('Years of Excellence');
    $response->assertSee('15+');
    $response->assertSee('Success Rate');
    $response->assertSee('95%');
    $response->assertSee('Locations');
    $response->assertSee('Across Gilgit-Baltistan');
    $response->assertDontSee('#2563EB', false);
    $response->assertSee('text-[#EF7F2E]', false);
    $response->assertSee('text-[#2AAC59]', false);
});

test('homepage renders stories of impact section with narrative and stats after our impact', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Stories of Impact');
    $response->assertSee('There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan.');
    $response->assertSee('Transforming Lives Through Education');
    $response->assertSee('Thanks to the Mehnaz Fatima Foundation, my daughter Ayesha, who has special needs, now reads, writes, and participates confidently in class activities.', false);
    $response->assertSee('Amina Fatima');
    $response->assertSee('Parent, Gilgit');
    $response->assertSee('100%');
    $response->assertSee('Attendance Rate');
    $response->assertSee('85%');
    $response->assertSee('Skill improvement');
    $response->assertSee('Parent Satisfaction');
    $response->assertSee('75%');
    $response->assertSee('Continue education');
    $response->assertSee('bg-[#EF7F2E]', false);
});

test('homepage renders get involved section with white background and 4 theme action cards', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Get Involved');
    $response->assertSee('There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan.');
    $response->assertSee('Donate');
    $response->assertSee('Volunteer');
    $response->assertSee('Career Opportunities');
    $response->assertSee('Corporate Partnership');
    $response->assertSee('Teaching Support');
    $response->assertSee('Teaching Positions');
    $response->assertSee('Administrative Roles');
    $response->assertSee('One-time Donation');
    $response->assertSee('Monthly Giving');
    $response->assertSee('Sponsor a Child');
    $response->assertSee('id="involved"', false);
});

test('homepage renders latest insights section with patron message and video gallery after get involved', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Latest Insights');
    $response->assertSee('Message from the Patron');
    $response->assertSee('Awareness Campaign on Digital Citizenship.');
    $response->assertSee('Sports week day 3, Game on Hai!');
    $response->assertSee('Annual Sports Week - 2024');
    $response->assertSee('Eid Milad Un Nabi Celebration at MFF');
    $response->assertSee('Defence Day Celebrations at MFF.');
    $response->assertSee('View Gallery');
    $response->assertSee('id="insights"', false);
});

test('homepage renders latest updates and events section after latest insights', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Latest Updates & Events');
    $response->assertSee('Product Achievement Alert');
    $response->assertSee('At Mehnaz Fatima Foundation, a Special Session');
    $response->assertSee('Ms. Jennifer Shield, an Inclusive Education expert');
    $response->assertSee('id="updates"', false);
});

test('bootstrap demo page renders successfully with bootstrap components', function () {
    $response = $this->get('/bootstrap-demo');

    $response->assertOk();
    $response->assertSee('Bootstrap 5 Component Showcase');
    $response->assertSee('demoModal');
    $response->assertSee('bootstrapAccordion');
});
