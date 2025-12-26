<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MentorHub - Find Your Perfect Mentor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h2>MentorHub</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#events">Events</a></li>
                <li><a href="#activities">Activities</a></li>
                <li><a href="#news">News</a></li>
                <li><a href="#services">Courses/Services</a></li>
                <li><a href="#mentors">Our Mentors</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact" class="btn-appointment">Book Your Appointment</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">{{ $pageContents['hero']->title ?? 'Find Your Perfect Mentor' }}</h1>
                <p class="hero-subtitle">{{ $pageContents['hero']->content ?? 'Connect with industry experts' }}</p>
            </div>
        </div>
        <div class="hero-bg"></div>
    </section>

    <!-- Events Section -->
    <section id="events" class="events">
        <div class="container">
            <h2 class="section-title">Upcoming Events</h2>
            <p class="section-description">Join us for exciting events and networking opportunities</p>
            <div class="content-grid">
                @forelse($events as $event)
                <div class="content-card">
                    @if($event->image_path)
                        <div class="content-image" style="background-image: url('{{ asset('storage/' . $event->image_path) }}');"></div>
                    @else
                        <div class="content-image" style="background: var(--gradient-1);"></div>
                    @endif
                    <div class="content-info">
                        <h3>{{ $event->title }}</h3>
                        <div class="event-meta">
                            <span class="event-date">📅 {{ $event->event_date->format('M d, Y - h:i A') }}</span>
                            <span class="event-venue">📍 {{ $event->venue }}</span>
                        </div>
                        <p>{{ $event->details }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center" style="grid-column: 1 / -1;">No upcoming events at the moment.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Activities Section -->
    <section id="activities" class="activities">
        <div class="container">
            <h2 class="section-title">Our Activities</h2>
            <p class="section-description">Explore our diverse range of activities and programs</p>
            <div class="content-grid">
                @forelse($activities as $activity)
                <div class="content-card">
                    @if($activity->image_path)
                        <div class="content-image" style="background-image: url('{{ asset('storage/' . $activity->image_path) }}');"></div>
                    @else
                        <div class="content-image" style="background: var(--gradient-2);"></div>
                    @endif
                    <div class="content-info">
                        <h3>{{ $activity->title }}</h3>
                        <p>{{ $activity->details }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center" style="grid-column: 1 / -1;">No activities available at this time.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="news" class="news">
        <div class="container">
            <h2 class="section-title">Latest News</h2>
            <p class="section-description">Stay updated with our latest announcements and updates</p>
            <div class="content-grid">
                @forelse($news as $item)
                <div class="content-card">
                    @if($item->image_path)
                        <div class="content-image" style="background-image: url('{{ asset('storage/' . $item->image_path) }}');"></div>
                    @else
                        <div class="content-image" style="background: var(--gradient-3);"></div>
                    @endif
                    <div class="content-info">
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->details }}</p>
                        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @empty
                <p class="text-center" style="grid-column: 1 / -1;">No news available.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title">{{ $pageContents['services']->title ?? 'Our Services' }}</h2>
            <p class="section-description">{{ $pageContents['services']->content ?? '' }}</p>
            <div class="services-grid">
                @forelse($services as $service)
                <div class="service-card">
                    <div class="service-icon">{{ $service->icon ?? '📦' }}</div>
                    <h3>{{ $service->title }}</h3>
                    <p>{{ $service->description }}</p>
                </div>
                @empty
                <p class="text-center" style="grid-column: 1 / -1;">No services available at this time.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Mentors Section -->
    <section id="mentors" class="mentors">
        <div class="container">
            <h2 class="section-title">Meet Our Expert Mentors</h2>
            <p class="section-description">Connect with professionals from top companies worldwide</p>
            <div class="mentors-grid">
                @forelse($mentors as $mentor)
                <div class="mentor-card">
                    <div class="mentor-image">
                        @if($mentor->image_path)
                            <img src="{{ asset('storage/' . $mentor->image_path) }}" alt="{{ $mentor->name }}">
                        @else
                            <div class="mentor-placeholder">{{ substr($mentor->name, 0, 1) }}</div>
                        @endif
                    </div>
                    <div class="mentor-info">
                        <h3>{{ $mentor->name }}</h3>
                        <p class="mentor-designation">{{ $mentor->designation }}</p>
                        <p class="mentor-company">{{ $mentor->company }}</p>
                        <p class="mentor-description">{{ $mentor->description }}</p>
                    </div>
                </div>
                @empty
                <p>No mentors available at the moment.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <h2 class="section-title">{{ $pageContents['about']->title ?? 'About Us' }}</h2>
                <p class="about-text">{{ $pageContents['about']->content ?? '' }}</p>
            </div>
        </div>
    </section>

    <!-- Contact / Appointment Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">{{ $pageContents['contact']->title ?? 'Book Your Appointment' }}</h2>
            <p class="section-description">{{ $pageContents['contact']->content ?? '' }}</p>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('appointment.store') }}" method="POST" class="appointment-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                        @error('phone')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="company">Company/Startup Name *</label>
                        <input type="text" id="company" name="company" value="{{ old('company') }}" required>
                        @error('company')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                    @error('message')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="btn-submit">Book Your Appointment</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 MentorHub. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
