# Pashnoorz Platform - Financial Operations Management System

Laravel-based financial transaction system demonstrating clean architecture with design patterns and SOLID principles.

## Design Principles

### 1. SOLID Principles

**Single Responsibility Principle (SRP)**
- Each class has one responsibility
- `BalanceService`: Manages balance operations only
- `DepositService`: Handles deposit logic only
- `WithdrawalService`: Handles withdrawal logic only
- `CommissionCalculator`: Calculates fees only

**Open/Closed Principle (OCP)**
- Blade components open for extension via slots/attributes
- Services extended without modifying existing code
- New calculation strategies added without changing base classes

**Dependency Inversion Principle (DIP)**
- Controllers depend on service abstractions, not concrete implementations
- High-level modules (Controllers) don't depend on low-level modules (Repositories)
- Both depend on abstractions (Interfaces)

### 2. DRY (Don't Repeat Yourself)
- 12 reusable Blade components eliminate view duplication
- Service layer prevents business logic duplication
- Repository pattern centralizes data access
- Result: Reduced 1,055 lines of duplicated code

### 3. Separation of Concerns
- **Controllers**: HTTP request/response handling
- **Services**: Business logic and calculations
- **Repositories**: Database queries and data access
- **Observers**: Side effects (invoice generation)
- **Resources**: API response transformation
- **Components**: Reusable UI elements

## Design Patterns

### 1. Repository Pattern
**Purpose**: Abstract data access layer from business logic

**Implementation**:
```php
// app/Repositories/BalanceRepository.php
class BalanceRepository {
    public function findByMember($memberId) { }
    public function create(array $data) { }
}

// Usage in Service
class BalanceService {
    public function __construct(BalanceRepository $repository) {
        $this->repository = $repository;
    }
}
```

**Benefits**:
- Centralized data access logic
- Easy to mock for testing
- Database changes don't affect business logic

### 2. Service Layer Pattern
**Purpose**: Encapsulate business logic separate from controllers

**Implementation**:
```php
// app/Services/DepositService.php
class DepositService {
    public function processDeposit($data) {
        // Calculate commission and tax
        // Validate business rules
        // Create transaction
        // Update balance
    }
}

// Controller usage
public function store(Request $request) {
    $result = $this->depositService->processDeposit($request->all());
    return redirect()->back()->with('success', 'Deposit created');
}
```

**Benefits**:
- Thin controllers
- Reusable business logic
- Easier unit testing

### 3. Observer Pattern
**Purpose**: Automatically trigger actions on model events

**Implementation**:
```php
// app/Observers/TransactionObserver.php
class TransactionObserver {
    public function created(Transaction $transaction) {
        // Auto-generate invoice when transaction is created
        Invoice::create([...]);
    }
}

// Register in AppServiceProvider
Transaction::observe(TransactionObserver::class);
```

**Benefits**:
- Decoupled invoice generation
- Automatic side effects
- Clean model classes

### 4. Strategy Pattern
**Purpose**: Different algorithms for different contexts

**Implementation**:
```php
// Different calculation strategies
class DepositCalculation {
    public function calculate($amount) {
        return $amount + ($amount * 0.08) + (($amount * 0.08) * 0.15);
    }
}

class WithdrawalCalculation {
    public function calculate($amount) {
        return $amount - ($amount * 0.08) - (($amount * 0.08) * 0.15);
    }
}
```

**Benefits**:
- Different calculation logic for deposits vs withdrawals
- Easy to add new calculation strategies
- Testable in isolation

## How to Use

### Installation
```bash
git clone <repository-url>
cd assessment
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Usage Flow

**1. Client Deposits**
- Login as client
- Navigate to /deposits/create
- Select project, enter amount, optional voucher
- System applies: Amount + 8% commission + 15% tax
- Invoice auto-generated via Observer pattern

**2. Withdrawals**
- Navigate to /withdrawals/create
- Select project, enter amount
- System deducts: 8% commission + 15% tax
- Balance updated via Service layer

**3. View Operations**
- Navigate to /operations
- See balance (calculated by Repository)
- List operations (loaded via AJAX)
- View invoices (formatted by Resource)

### Testing
```bash
php artisan test
php artisan test --filter=BalanceServiceTest
```

Coverage: 71 tests, 168 assertions

### Architecture Components

**Services** (app/Services/):
- `BalanceService`: Financial operations
- `DepositService`: Deposit processing
- `WithdrawalService`: Withdrawal processing
- `CommissionCalculator`: Fee calculations

**Repositories** (app/Repositories/):
- `BalanceRepository`
- `DepositRepository`
- `WithdrawalRepository`

**Observers** (app/Observers/):
- `TransactionObserver`: Invoice on deposit
- `BalanceObserver`: Invoice on withdrawal

**Resources** (app/Http/Resources/):
- `BalanceResource`: API transformation
- `BalanceDetailResource`: Detailed API response

**Components** (resources/views/components/):
- 12 reusable Blade components
- DRY principle applied to views

## Key Takeaways

1. **Repository Pattern** separates data access from business logic
2. **Service Layer** keeps controllers thin and logic reusable
3. **Observer Pattern** handles side effects automatically
4. **Strategy Pattern** provides flexible calculation methods
5. **SOLID Principles** make code maintainable and testable
6. **DRY Principle** eliminates code duplication

**Version**: 1.0.0
**License**: MIT
