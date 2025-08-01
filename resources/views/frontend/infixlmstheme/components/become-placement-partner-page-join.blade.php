<div class="placement-partner-join-section py-5">
    <div class="container">
        <h2 class="mb-4">{{ __('Join as a Placement Partner') }}</h2>
        <p>{{ __('Partner with us to provide amazing job opportunities to our learners.') }}</p>

        <form action="{{ route('placementPartner.submit') }}" method="POST" id="placementPartnerForm">
            @csrf
            <div class="form-group">
                <label for="company_name">{{ __('Company Name') }}</label>
                <input type="text" name="company_name" id="company_name" class="form-control" value="{{ old('company_name') }}" required>
            </div>

            <div class="form-group">
                <label for="contact_person">{{ __('Contact Person') }}</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person') }}" required>
            </div>

            <div class="form-group">
                <label for="email">{{ __('Email Address') }}</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="phone">{{ __('Phone Number') }}</label>
                <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>

            <div class="form-group">
                <label for="message">{{ __('Message') }}</label>
                <textarea name="message" id="message" class="form-control" rows="4">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary mt-3">{{ __('Submit') }}</button>
        </form>
    </div>
</div>
