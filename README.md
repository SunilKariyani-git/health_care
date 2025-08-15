# Healthcare Appointment Booking API

A comprehensive RESTful API built with Laravel 11 that allows users to book, view, and cancel healthcare appointments. The API includes user authentication, healthcare professional management, and appointment scheduling with conflict detection.

## Features

- **User Authentication**: Registration, login, and logout with Laravel Sanctum
- **Healthcare Professional Management**: List all available healthcare professionals
- **Appointment Booking**: Book appointments with double-booking prevention
- **Appointment Management**: View, cancel, and complete appointments
- **Business Logic**: 24-hour cancellation policy and availability checking
- **API Documentation**: Complete Swagger/OpenAPI documentation
- **Database Seeding**: Sample data for testing and development

## Requirements

- PHP 8.2+
- Laravel 11
- MySQL 8.0+
- Composer
- Node.js & NPM (for frontend assets)

## Installation

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd health_care
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=healthcare_appointments
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database with sample data**
   ```bash
   php artisan db:seed
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## API Endpoints

### Authentication

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | `/api/auth/register` | User registration | No |
| POST | `/api/auth/login` | User login | No |
| POST | `/api/auth/logout` | User logout | Yes |

### Healthcare Professionals

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/healthcare-professionals` | List all professionals | No |

### Appointments

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/appointments` | List user appointments | Yes |
| POST | `/api/appointments` | Book new appointment | Yes |
| GET | `/api/appointments/{id}` | Get appointment details | Yes |
| DELETE | `/api/appointments/{id}` | Cancel appointment | Yes |
| PATCH | `/api/appointments/{id}/complete` | Mark as completed | Yes |

## API Documentation

The API documentation is available at `/api/documentation` when running the application. This provides an interactive Swagger UI where you can:

- View all available endpoints
- Test API calls directly from the browser
- See request/response schemas
- Authenticate with your API tokens

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `email_verified_at` - Email verification timestamp
- `created_at`, `updated_at` - Timestamps

### Healthcare Professionals Table
- `id` - Primary key
- `name` - Professional's full name
- `specialty` - Medical specialty
- `description` - Professional description
- `email` - Unique email address
- `phone` - Contact phone number
- `license_number` - Medical license number
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

### Appointments Table
- `id` - Primary key
- `user_id` - Foreign key to users table
- `healthcare_professional_id` - Foreign key to healthcare_professionals table
- `appointment_start_time` - Appointment start datetime
- `appointment_end_time` - Appointment end datetime
- `status` - Enum: 'booked', 'completed', 'cancelled'
- `notes` - Appointment notes
- `cancellation_reason` - Reason for cancellation
- `created_at`, `updated_at` - Timestamps

## Business Logic

### Appointment Booking
- Prevents double-booking for healthcare professionals
- Ensures appointment times are in the future
- Validates appointment duration (end time must be after start time)

### Appointment Cancellation
- Users can only cancel their own appointments
- Cancellation is not allowed within 24 hours of appointment time
- Cancelled appointments require a reason

### Security
- Token-based authentication using Laravel Sanctum
- Users can only access their own appointments
- Input validation and sanitization

## Testing

Run the test suite with:
```bash
php artisan test
```

## Sample Data

The seeder provides:
- 5 sample healthcare professionals across different specialties
- 3 sample users for testing
- All users have the password: `password123`

## API Usage Examples

### Register a new user
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Book an appointment
```bash
curl -X POST http://localhost:8000/api/appointments \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "healthcare_professional_id": 1,
    "appointment_start_time": "2024-01-15T10:00:00Z",
    "appointment_end_time": "2024-01-15T11:00:00Z",
    "notes": "Regular checkup"
  }'
```

## Future Improvements

If given more time, I would implement:

1. **Advanced Scheduling Features**
   - Recurring appointments
   - Appointment reminders via email/SMS
   - Calendar integration

2. **Enhanced User Management**
   - User profiles with medical history
   - Role-based access control (patients, doctors, admins)
   - Email verification

3. **Payment Integration**
   - Stripe/PayPal integration
   - Insurance verification
   - Billing management

4. **Advanced Search & Filtering**
   - Search healthcare professionals by specialty/location
   - Filter appointments by date range/status
   - Pagination for large datasets

5. **Real-time Features**
   - WebSocket notifications for appointment updates
   - Live availability checking
   - Chat functionality between patients and professionals

6. **Analytics & Reporting**
   - Appointment statistics
   - Professional performance metrics
   - Patient satisfaction surveys

7. **Mobile App Support**
   - Push notifications
   - Offline capability
   - Mobile-optimized endpoints

8. **Integration Capabilities**
   - Electronic Health Records (EHR) integration
   - Third-party calendar systems
   - Telemedicine platform integration

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes with clear commit messages
4. Push to the branch
5. Create a Pull Request

## License

This project is licensed under the MIT License.

## Support

For questions or support, please contact: mlakdawala@aecordigital.com
