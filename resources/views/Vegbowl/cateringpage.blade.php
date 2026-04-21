@extends('Layouts.app')
@section('title','Vegbowl | Catering')
@section('content')

<link rel="stylesheet" href="{{asset('css/catering.css')}}">

    <div class="page-wrapper">

        <!-- LEFT IMAGES -->
        <div class="left-column">

            <!-- CORPORATE -->
            <div class="highlight-image catering-card active" data-type="corporate">
                <div class="container-image">
                    <img src="img/2.png" alt="">
                    <div class="image-text">
                        Corporate<br>
                        <span class="catering-text">CATERING</span>
                    </div>
                </div>
            </div>

            <!-- EVENT -->
            <div class="rounded-image catering-card" data-type="event">
                <div class="container-image">
                    <img src="img/1.png" alt="">
                    <div class="image-text">
                        Event<br>
                        <span class="catering-text">CATERING</span>
                    </div>
                </div>
            </div>

        </div>


        <!-- RIGHT CONTENT -->
        <div class="right-column">
            <div class="catering-content active" id="corporate">
                <div class="header">
                    <h2>Corporate</h2>
                    <h1>CATERING</h1>
                    <p>
                        The point of using Lorem Ipsum is that it has a more-or-less normal.<br>
                        Many desktop publishing packages and web page editors.
                    </p>
                </div>


               <div class="form-container">
    <form method="POST" action="{{ route('corporate-catering.store') }}">
        @csrf

        <!-- {{-- Success message --}}
        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif -->

        <div class="input-group full-width">
            <input type="text" name="names" placeholder="Name"
                   value="{{ old('names') }}" required >
            @error('names')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">
            <div class="input-group half-width">
                <input type="email" name="email" placeholder="Email"
                       value="{{ old('email') }}" required>
                <span class="icon"><img src="img/i7.gif" alt="email"></span>
                @error('email')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="input-group half-width">
                <input type="tel" name="phone" placeholder="Phone Number"
                       value="{{ old('phone') }}" required>
                <span class="icon"><img src="img/i4.gif" alt="phone"></span>
                @error('phone')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="input-group half-width">
                <input type="text" name="date" placeholder="Date"
                       onfocus="this.type='date'"
                       onblur="this.type='text'"
                       value="{{ old('date') }}" required>
                <span class="icon"><img src="img/i5.gif" alt="calendar"></span>
                @error('date')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="input-group half-width">
                <input type="text" name="time" placeholder="Time"
                       onfocus="this.type='time'"
                       onblur="this.type='text'"
                       value="{{ old('time') }}" required >
                <span class="icon"><img src="img/i3.gif" alt="clock"></span>
                @error('time')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="select-group half-width">
                <select name="price_range" required >
                    <option value="" disabled selected hidden>Price Range</option>
                    <option value="Low" {{ old('price_range')=='Low'?'selected':'' }}>Low</option>
                    <option value="Medium" {{ old('price_range')=='Medium'?'selected':'' }}>Medium</option>
                    <option value="High" {{ old('price_range')=='High'?'selected':'' }}>High</option>
                </select>
                <img src="img/i1.gif" alt="arrow">
                @error('price_range')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="select-group half-width">
                <select name="quantity" required>
                    <option value="" disabled selected hidden>Quantity</option>
                    <option value="1" {{ old('quantity')=='1'?'selected':'' }}>1</option>
                    <option value="2" {{ old('quantity')=='2'?'selected':'' }}>2</option>
                    <option value="3+" {{ old('quantity')=='3+'?'selected':'' }}>3+</option>
                </select>
                <img src="img/i2.gif" alt="arrow">
                @error('quantity')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="button">
            <button type="submit">Submit Query</button>
        </div>
    </form>
</div>


            </div>

            <!--event catering--->

            <!-- EVENT CATERING -->
<div class="catering-content" id="event">
    <div class="header">
        <h2>Event</h2>
        <h1>CATERING</h1>
        <p>
            The point of using Lorem Ipsum is that it has a more-or-less normal.<br>
            Many desktop publishing packages and web page editors.
        </p>
    </div>

    <div class="form-container">
        <form method="POST" action="{{ route('event-catering.store') }}">
            @csrf

            <!-- {{-- Success message --}}
            @if(session('success_event'))
                <p style="color: green;">{{ session('success_event') }}</p>
            @endif -->

            <div class="input-group full-width">
                <input type="text" name="event_name" placeholder="Name" value="{{ old('event_name') }}" required>
                @error('event_name')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">
                <div class="input-group half-width">
                    <input type="email" name="event_email" placeholder="Email" value="{{ old('event_email') }}" required>
                    <span class="icon"><img src="img/i7.gif" alt="email"></span>
                    @error('event_email')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="input-group half-width">
                    <input type="tel" name="event_phone" placeholder="Phone Number" value="{{ old('event_phone') }}" required>
                    <span class="icon"><img src="img/i4.gif" alt="phone"></span>
                    @error('event_phone')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="select-group full-width">
                <select name="event_type" required>
                    <option value="" disabled selected hidden>Event Type</option>
                    <option value="Wedding" {{ old('event_type')=='Wedding'?'selected':'' }}>Wedding</option>
                    <option value="Birthday" {{ old('event_type')=='Birthday'?'selected':'' }}>Birthday Party</option>
                    <option value="Corporate Event" {{ old('event_type')=='Corporate Event'?'selected':'' }}>Corporate Event</option>
                    <option value="House Party" {{ old('event_type')=='House Party'?'selected':'' }}>House Party</option>
                    <option value="Festival" {{ old('event_type')=='Festival'?'selected':'' }}>Festival</option>
                </select>
                <img src="img/i1.gif" alt="arrow">
                @error('event_type')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">
                <div class="input-group half-width">
                    <input type="text" name="event_date" placeholder="Date"
                        onfocus="this.type='date'"
                        onblur="this.type='text'"
                        value="{{ old('event_date') }}"
                        required>
                    <span class="icon"><img src="img/i5.gif" alt="calendar"></span>
                    @error('event_date')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
                <div class="input-group half-width">
                    <input type="text" name="event_time" placeholder="Time"
                        onfocus="this.type='time'"
                        onblur="this.type='text'"
                        value="{{ old('event_time') }}"
                        required>
                    <span class="icon"><img src="img/i3.gif" alt="clock"></span>
                    @error('event_time')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="select-group half-width">
                    <select name="event_price_range" required>
                        <option value="" disabled selected hidden>Price Range</option>
                        <option value="Low" {{ old('event_price_range')=='Low'?'selected':'' }}>Low</option>
                        <option value="Medium" {{ old('event_price_range')=='Medium'?'selected':'' }}>Medium</option>
                        <option value="High" {{ old('event_price_range')=='High'?'selected':'' }}>High</option>
                    </select>
                    <img src="img/i1.gif" alt="arrow">
                    @error('event_price_range')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="select-group half-width">
                    <select name="event_quantity" required>
                        <option value="" disabled selected hidden>Quantity</option>
                        <option value="1" {{ old('event_quantity')=='1'?'selected':'' }}>1</option>
                        <option value="2" {{ old('event_quantity')=='2'?'selected':'' }}>2</option>
                        <option value="3+" {{ old('event_quantity')=='3+'?'selected':'' }}>3+</option>
                    </select>
                    <img src="img/i2.gif" alt="arrow">
                    @error('event_quantity')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="button">
                <button type="submit">Submit Query</button>
            </div>
        </form>
    </div>
</div>


        </div>
    </div>

        <script>
        const cards = document.querySelectorAll('.catering-card');
        const contents = document.querySelectorAll('.catering-content');

        function switchCatering(card) {
            const type = card.dataset.type;

            // remove active
            cards.forEach(c => c.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));

            // add active
            card.classList.add('active');
            document.getElementById(type).classList.add('active');
        }

        cards.forEach(card => {
            card.addEventListener('mouseenter', () => switchCatering(card));
            card.addEventListener('click', () => switchCatering(card));
        });
    </script>
@endsection