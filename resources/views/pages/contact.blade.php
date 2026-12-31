@extends('layouts.app')
@section('title', 'Contact Ajay')
@section('content')
<main class="shell page-main contact-page"><section class="contact-layout"><div class="contact-intro"><p class="eyebrow">The start of something good</p><h1>Let's make a<br><span class="serif-accent">little movie.</span></h1><p>Share what you're working on—even if it's still just an idea. I'm Ajay, and I'll get back to you as soon as I can.</p><div class="contact-note"><span class="status-dot"></span> Freelance video editor · Open to projects</div><div class="contact-direct"><span>OR REACH ME DIRECTLY</span><a class="contact-detail" href="tel:09753802781"><span>PHONE</span><strong>0975 380 2781</strong><b aria-hidden="true">↗</b></a><a class="contact-detail" href="mailto:ajaypascual2006@gmail.com"><span>GMAIL</span><strong>ajaypascual2006@gmail.com</strong><b aria-hidden="true">↗</b></a></div></div>
    <div class="contact-form-wrap">
        @if (session('success'))
            <div class="notice notice-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice notice-error" role="alert"><strong>Please check the form and try again.</strong><ul>
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul></div>
        @endif
        <form class="contact-form" method="post" action="{{ route('contact.store') }}">@csrf
            <div class="honeypot" aria-hidden="true"><label for="website">Leave this blank</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
            <div class="form-row"><label>Your name<input name="name" type="text" autocomplete="name" maxlength="120" required value="{{ old('name') }}" placeholder="How should I call you?"></label><label>Email address<input name="email" type="email" autocomplete="email" maxlength="190" required value="{{ old('email') }}" placeholder="you@example.com"></label></div>
            <div class="form-row"><label>What are you making?<select name="project_type"><option value="">Choose a project type</option>@foreach (['Brand / campaign film', 'Social / short-form', 'YouTube / creator content', 'Documentary / story-led', 'Something else'] as $type)<option value="{{ $type }}" @selected(old('project_type') === $type)>{{ $type }}</option>@endforeach</select></label><label>Budget range <span class="optional">(optional)</span><select name="budget"><option value="">Not sure yet</option>@foreach (['Under $500', '$500–$1,500', '$1,500–$3,000', '$3,000+', 'Let’s discuss'] as $budget)<option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>@endforeach</select></label></div>
            <label>Tell me a little about it<textarea name="message" rows="5" maxlength="5000" required placeholder="The idea, the timeline, the footage you have (or don't)—whatever's useful.">{{ old('message') }}</textarea></label>
            <div class="form-submit"><p>No pressure. No complicated forms.<br>Just a good place to start.</p><button class="button button-primary" type="submit">Send your note <span aria-hidden="true">↗</span></button></div>
        </form>
    </div></section></main>
@endsection
