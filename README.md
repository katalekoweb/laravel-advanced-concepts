# 1 - Laravel Advanced Concepts

## Service Container

### What is service container?
The Laravel service container is a powerful tool for managing class dependencies and performing dependency injection. 
Dependency injection is a fancy phrase that essentially means this: class dependencies are "injected" into the class 
via the constructor or, in some cases, "setter" methods. (Laravel Docs)

### What is Dependecy Injection?
Dependency Injection (DI) is a software design pattern used to make code more modular, testable, and easier to maintain.\
In simple terms, dependency injection means that instead of a class creating its own dependencies, 
those dependencies are provided (injected) from the outside \ \
Dependencies classes can be passed via constructor or setters methods

### What is service provider?
Service providers are the central place of all Laravel application bootstrapping. 
Your own application, as well as all of Laravel's core services, 
are bootstrapped via service providers. (Laravel Docs)

### What is contextual binding?
Sometimes you may have two classes that utilize the same interface, 
but you wish to inject different implementations into each class. For example, two controllers may 
depend on different implementations of the Illuminate\Contracts\Filesystem\Filesystem contract. 
Laravel provides a simple, fluent interface for defining this behavior. (Laravel Docs)

### What are Facades?
Facades provide a "static" interface to classes that are available in the application's service container. 
Laravel ships with many facades which provide access to almost all of Laravel's features.
