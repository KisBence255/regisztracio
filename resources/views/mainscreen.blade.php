@extends('layout')

@section('content')
<div class="container" style="max-width: 800px;">
    <div id="step-main" class="step active" style="text-align: left;">


            <h2 style="justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">🌍 Welcome aboard!</h2>

        <p style="color: #666; margin-bottom: 30px; text-align: center;">Start planning your next adventure, or see where others are traveling!</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">

            <div style="background: #f8f9fa; border: 1px solid #e1e4e8; border-radius: 12px; padding: 25px; text-align: center;">
                <div style="font-size: 3em; margin-bottom: 15px;">✈️</div>
                <h3 style="margin-bottom: 10px;">Plan a New Trip</h3>
                <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Create a new itinerary and share it with your friends.</p>
                <button class="btn">Start Planning</button>
            </div>

            <div style="background: #f8f9fa; border: 1px solid #e1e4e8; border-radius: 12px; padding: 25px; text-align: center;">
                <div style="font-size: 3em; margin-bottom: 15px;">📸</div>
                <h3 style="margin-bottom: 10px;">Explore</h3>
                <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Check out travel stories and photos from other travelers.</p>
                <button class="btn" style="background-color: var(--accent-color, #2ed573);">Get Inspired</button>
            </div>

            <div style="background: #f8f9fa; border: 1px solid #e1e4e8; border-radius: 12px; padding: 25px; text-align: center;">
                <div style="font-size: 3em; margin-bottom: 15px;">🎒</div>
                <h3 style="margin-bottom: 10px;">My Profile</h3>
                <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Edit your personal details and your bio.</p>
                <a href="{{ route('profile.edit') }}" class="btn" style="background-color: #576574; display: block; text-decoration: none; text-align: center; margin-top: 15px;">Edit Profile</a>
            </div>

        </div>
    </div>
</div>
@endsection
