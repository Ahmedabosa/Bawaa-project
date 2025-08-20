# Security Management Flutter Mobile App

## Project Overview
A comprehensive Flutter mobile application for managing vehicle visits and departures at residential complexes in Egypt. Features Arabic OCR license plate recognition, simple UI design, and integration with Laravel backend.

## Architecture
- **Clean Architecture**: Domain, Data, Presentation layers
- **State Management**: BLoC pattern with flutter_bloc
- **Dependency Injection**: GetIt service locator
- **Network**: Dio HTTP client with Retrofit
- **Local Storage**: Hive for offline data
- **Language**: Arabic (Egypt) with Cairo font

## Key Features Implemented

### 1. Authentication System
- **Login Page**: Arabic UI with email, password, and gate selection
- **User Management**: Role-based access (guard, admin, supervisor)
- **Gate Selection**: Security guards select their assigned gate
- **Token Management**: JWT tokens with refresh capability
- **Offline Support**: Local user data caching

### 2. Project Structure
```
lib/
├── app/                    # App configuration and routing
├── core/                   # Core utilities and services
│   ├── di/                # Dependency injection
│   ├── errors/            # Error handling
│   ├── network/           # API client and network info
│   ├── usecases/          # Base use case interface
│   └── utils/             # Constants and utilities
├── features/              # Feature modules
│   ├── authentication/    # Login and user management
│   ├── visit_recording/   # Visit entry/exit recording
│   └── camera_ocr/        # Camera and OCR processing
└── shared/                # Shared components and services
```

### 3. Dependencies
- **flutter_bloc**: State management
- **dio & retrofit**: HTTP client and API integration
- **camera & google_ml_kit**: Camera and OCR functionality
- **hive**: Local database
- **shared_preferences**: Simple key-value storage
- **dartz**: Functional programming (Either type)
- **equatable**: Value equality
- **flutter_screenutil**: Responsive design
- **arabic_numbers**: Arabic number formatting

### 4. UI Design
- **Arabic-first**: RTL layout with Arabic text
- **Cairo Font**: Professional Arabic typography
- **Material Design**: Modern, clean interface
- **Responsive**: Adapts to different screen sizes
- **Color Scheme**: Blue primary (#2196F3) with professional styling

## Next Steps
1. **Visit Recording Feature**: Camera integration and form UI
2. **OCR Processing**: License plate and ID recognition
3. **Home Dashboard**: Current visits and statistics
4. **Offline Sync**: Handle network connectivity issues
5. **Testing**: Unit and integration tests

## Integration with Backend
- **API Endpoints**: Matches Laravel backend routes
- **Authentication**: JWT token-based auth
- **Data Models**: Consistent with backend entities
- **Error Handling**: Proper error mapping and user feedback

## Egyptian Market Considerations
- **Arabic Language**: Full RTL support
- **Simple UI**: Minimal input fields as requested
- **License Plate Format**: Egyptian format validation
- **Cultural Design**: Appropriate colors and styling
- **Offline Capability**: Works without constant internet

This Flutter app provides a professional, Arabic-focused mobile solution for residential complex security management, designed specifically for the Egyptian market with simple, efficient workflows for security staff.

