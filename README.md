# PamojaEvents 🎉

A modern, full-featured event management and ticketing platform built with Laravel, Livewire, and Flux UI. Designed for event organizers to create, manage, and monetize events with ease.

## 📋 Overview

PamojaEvents is a SaaS-ready event management system that enables teams to:
- Create and manage multiple events simultaneously
- Generate and scan QR-coded tickets
- Process payments securely through Stripe
- Track analytics and revenue trends
- Collaborate with team members using role-based permissions
- Authenticate users with 2FA support

## ✨ Key Features

### Event Management
- **Event Creation**: Create events with detailed information (title, description, location, date, time, price)
- **Event Status Tracking**: Draft, active, and completed event statuses
- **Event Banners**: Upload custom banners for each event
- **Event Filtering & Search**: Search and filter events by title, location, or status
- **Event Analytics**: View attendee stats, revenue trends, and performance metrics

### Ticketing System
- **QR Code Generation**: Automatic QR code generation for each ticket
- **QR Code Scanning**: Real-time ticket verification at events using device camera
- **Ticket History**: Track all ticket transactions and statuses
- **Ticket Types**: Support for different ticket tiers and pricing

### Payment Processing
- **Stripe Integration**: Secure payment processing for ticket purchases
- **Transaction History**: Detailed payment and transaction records
- **Revenue Tracking**: Real-time revenue analytics and reports
- **Multi-currency Support**: Stripe handles multiple currencies

### Team & Collaboration
- **Multi-Tenant Architecture**: Separate event management per team
- **Team Management**: Invite and manage team members
- **Role-Based Access**: Fine-grained permissions for team roles
- **Team Invitations**: Shareable links for team member onboarding

### User Experience
- **Responsive Design**: Mobile-first design with Tailwind CSS
- **Real-time Interactions**: Livewire-powered reactive components
- **Modern UI Components**: Flux UI for polished interface
- **Dark Mode Support**: Full dark theme implementation

### Authentication & Security
- **User Registration**: Easy account creation with email verification
- **Two-Factor Authentication**: 2FA support with TOTP codes
- **Password Reset**: Secure password recovery flow
- **Laravel Fortify**: Enterprise-grade authentication backend

## 🏗️ Architecture

### Tech Stack
- **Framework**: Laravel 13 (PHP 8.3)
- **Frontend**: Livewire 4 + Alpine.js
- **UI Components**: Flux UI 2
- **Styling**: Tailwind CSS 4
- **Database**: PostgreSQL
- **Testing**: Pest 4
- **Code Quality**: Laravel Pint
- **Icons**: Blade Heroicons

### Project Structure
```
PamojaEvents/
├── app/
│   ├── Models/              # Eloquent models (Event, Ticket, Team, User, etc.)
│   ├── Http/Controllers/    # Route handlers
│   ├── Actions/             # Fortify auth actions
│   └── Http/Middleware/     # Custom middleware
├── resources/
│   ├── views/
│   │   ├── components/      # Reusable Blade components
│   │   ├── events/          # Event-related views
│   │   ├── tickets/         # Ticket views
│   │   ├── payments/        # Payment views
│   │   ├── layouts/         # Layout templates
│   │   └── pages/           # Page templates
│   └── css/                 # Tailwind CSS
├── routes/
│   ├── web.php              # Web routes
│   └── api.php              # API routes (optional)
├── database/
│   ├── migrations/          # Schema migrations
│   └── seeders/             # Database seeders
├── tests/
│   ├── Feature/             # Feature tests
│   └── Unit/                # Unit tests
└── config/                  # Configuration files
```

## 📊 Database Models

### Core Models
- **User**: Application users with authentication
- **Team**: Organization/team entity for multi-tenancy
- **Event**: Events created by teams
- **Ticket**: Tickets for events with QR codes
- **TeamInvitation**: Team member invitations
- **Membership**: User membership in teams

### Model Relationships
```
Team hasMany Events
Team hasMany Memberships
Team hasMany TeamInvitations
Event hasMany Tickets
User hasMany Memberships
User hasMany TeamInvitations
```

## 🚀 Getting Started

### Prerequisites
- PHP 8.3 or higher
- Composer
- Node.js 18+
- PostgreSQL 12+
- Stripe account (for payment processing)

### Installation

1. **Clone Repository**
```bash
git clone <repository-url>
cd PamojaEvents
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure `.env`**
```env
APP_NAME=PamojaEvents
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pamoja_events
DB_USERNAME=postgres
DB_PASSWORD=your_password

STRIPE_PUBLIC_KEY=pk_test_...
STRIPE_SECRET_KEY=sk_test_...
```

5. **Database Setup**
```bash
php artisan migrate
php artisan seed:all  # Optional: populate seed data
```

6. **Build Assets**
```bash
npm run build
```

7. **Start Development Server**
```bash
php artisan serve
```

Visit `http://localhost:8000` and register a new account.

## 🔧 Development

### Development Server with Hot Reload
```bash
npm run dev
```

### Run Tests
```bash
php artisan test                    # All tests
php artisan test --filter=EventTest # Specific test
php artisan test --compact          # Minimal output
```

### Code Formatting
```bash
vendor/bin/pint              # Fix formatting issues
vendor/bin/pint --test       # Check without fixing
```

### Tinker (Laravel Shell)
```bash
php artisan tinker
>>> User::count()
>>> Event::where('status', 'active')->get()
```

## 📡 API Endpoints

### Events
- `GET /events` - List all team events (paginated)
- `POST /events` - Create new event
- `GET /events/{id}` - View event details
- `PATCH /events/{id}` - Update event
- `DELETE /events/{id}` - Delete event
- `GET /events/{id}/view` - Public event page

### Tickets
- `GET /tickets` - List all tickets
- `GET /tickets/{id}` - View ticket details
- `POST /tickets/checkout` - Create ticket purchase
- `GET /tickets/{id}/scan` - QR code scanner page
- `POST /tickets/{id}/verify` - Verify ticket at event

### Payments
- `GET /payments` - Payment history
- `POST /payments/webhook` - Stripe webhook handler

### Team Management
- `GET /teams` - List teams
- `POST /teams` - Create team
- `PATCH /teams/{id}` - Update team
- `POST /teams/{id}/members` - Add team member
- `DELETE /teams/{id}/members/{userId}` - Remove member

## 🎯 Core Features Deep Dive

### Event Management Workflow
1. User creates event with details and banner
2. System generates unique event slug
3. Event appears in team dashboard
4. Users can search/filter events
5. Team members can edit or delete events
6. Events transition through statuses (draft → active → completed)

### Ticketing Workflow
1. User creates event with ticket price
2. Buyers browse public event page
3. Buyers purchase tickets via Stripe
4. System generates unique QR code per ticket
5. At event, organizer scans QR codes
6. System verifies ticket and marks as used

### Team Collaboration
1. Team owner invites members via email
2. Invitees accept invitation
3. Members assigned roles (owner, admin, member)
4. Each role has specific permissions
5. Members can manage events based on permissions

## 🔐 Security Features

- **CSRF Protection**: Built-in Laravel CSRF tokens
- **SQL Injection Prevention**: Eloquent ORM with parameterized queries
- **Password Security**: Bcrypt password hashing
- **Rate Limiting**: API rate limiting on sensitive endpoints
- **Email Verification**: Required email verification before access
- **Two-Factor Authentication**: TOTP-based 2FA support
- **Team Isolation**: Multi-tenant data isolation by team
- **HTTPS Ready**: Full SSL/TLS support

## 📱 User Roles & Permissions

### User Roles
- **Team Owner**: Full access to team and events
- **Admin**: Manage events, members, and payments
- **Member**: View and manage assigned events
- **Viewer**: Read-only access to events

### Permission System
- Create/Edit/Delete events
- Manage team members
- View analytics and revenue
- Process refunds
- Export data

## 🧪 Testing

### Test Structure
```
tests/
├── Feature/
│   ├── Settings/
│   ├── Teams/
│   └── Events/
└── Unit/
```

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/Events/EventTest.php

# Run with coverage
php artisan test --coverage

# Filter by name
php artisan test --filter=testUserCanCreateEvent
```

### Writing Tests
```php
test('user can create event', function () {
    $user = User::factory()->create();
    $team = Team::factory()->for($user)->create();
    
    $response = $this->actingAs($user)->post(route('events.store'), [
        'title' => 'Test Event',
        'location' => 'Nairobi',
        'date' => now()->addDay()->toDateString(),
        'price' => 50.00,
    ]);
    
    $response->assertRedirect(route('events.index'));
    assertDatabaseHas('events', ['title' => 'Test Event']);
});
```

## 📦 Deployment

### Production Checklist
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Set up database backups
- [ ] Configure SSL certificate
- [ ] Set up monitoring and logging
- [ ] Configure Stripe production keys
- [ ] Test payment processing end-to-end

### Deployment Commands
```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan migrate --force
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🐛 Troubleshooting

### Common Issues

**Livewire components not updating**
- Clear view cache: `php artisan view:clear`
- Check Alpine.js is loaded: Ensure `@fluxScripts` in layout

**Database connection errors**
- Verify PostgreSQL is running
- Check `.env` database credentials
- Run `php artisan migrate:refresh`

**Payment processing failing**
- Verify Stripe keys in `.env`
- Check webhook configuration in Stripe dashboard
- Review Stripe logs for errors

**QR code not scanning**
- Ensure camera permissions granted
- Test with different QR code reader
- Regenerate QR codes

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Livewire Documentation](https://livewire.laravel.com)
- [Flux UI Components](https://fluxui.dev)
- [Tailwind CSS](https://tailwindcss.com)
- [Stripe Documentation](https://stripe.com/docs)

## 🤝 Contributing

We welcome contributions! Please:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Code Standards
- Follow PSR-12 style guide (enforced by Pint)
- Write tests for new features
- Update documentation as needed
- Keep commits atomic and well-described

## 📄 License

This project is licensed under the MIT License - see LICENSE file for details.

## 👥 Support & Contact

- **Issues**: Open an issue on GitHub
- **Discussions**: Use GitHub Discussions for ideas
- **Email**: Support via project contact

## 🎓 Learning Resources

Recommended reading to understand the codebase:
- Laravel Livewire fundamentals
- Event-driven architecture patterns
- SaaS multi-tenancy design
- Stripe payment integration
- QR code generation and scanning

---

**Made with ❤️ for event organizers**

Started: 2024 | Last Updated: 2026
