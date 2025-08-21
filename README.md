# Database Maestro

A powerful console application for managing database connections and creating new databases. Built with Laravel, Database Maestro provides an intuitive command-line interface for connecting to existing databases or creating new ones.

## Features

- **Multiple Database Support**: MySQL, PostgreSQL, SQLite, and SQL Server
- **Interactive Console Interface**: User-friendly menu-driven interface
- **Connection Testing**: Test database connections before saving
- **Database Creation**: Create new databases if they don't exist
- **Connection Management**: List, create, test, and delete database connections
- **Validation**: Comprehensive input validation for all database types

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd database-maestro
```

2. Install dependencies:
```bash
composer install
```

3. Set up the environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure the database for the application itself:
```bash
# Edit .env file to set up the application's database
# For SQLite (recommended for the application):
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database-maestro.sqlite
```

5. Run migrations:
```bash
php artisan migrate
```

## Usage

### Main Menu

## 🚀 Features

### Core Capabilities

| Category | Features | Status |
|----------|----------|--------|
| **Database Synchronization** | 5 comprehensive sync methods | ✅ Complete |
| **Database Comparison** | Schema & data analysis | ✅ Complete |
| **Database Management** | Connection, migration, seeder management | ✅ Complete |
| **Database Statistics** | Performance metrics & monitoring | ✅ Complete |
| **Settings & Configuration** | Environment & security management | ✅ Complete |
| **User Interface** | Professional console GUI | ✅ Complete |
| **Safety & Validation** | Backup, rollback, validation | ✅ Complete |

### Advanced Features

- 🔧 **Multiple Sync Engines** - Choose from 5 different synchronization methods
- 📈 **Real-time Monitoring** - Live database performance tracking
- 🔒 **Security Management** - Environment validation and best practices
- 📋 **Comprehensive Reporting** - Detailed analysis and status reports
- 🎨 **Professional UI** - Color-coded output and interactive menus

---

## ⚡ Quick Start

Run the application to access the interactive menu:

```bash
php artisan db:maestro
```

This will display:
```
=== Database Maestro ===

1. List all connections
2. Create new connection
3. Test connection
4. Delete connection
5. Exit

Choose an option (1-5):
```

### Direct Commands

You can also run specific commands directly:

```bash
# List all connections
php artisan db:maestro list

# Create a new connection
php artisan db:maestro create

# Test a connection
php artisan db:maestro test

# Delete a connection
php artisan db:maestro delete
```

### Creating Database Connections

When creating a new connection, the application will guide you through the process:

1. **Connection Name**: A descriptive name for your connection
2. **Database Type**: Choose from MySQL, PostgreSQL, SQLite, or SQL Server
3. **Database Details**: 
   - For server databases: Host, Port, Username, Password, Database name
   - For SQLite: Database file path
4. **Testing**: Option to test the connection before saving
5. **Database Creation**: Option to create the database if it doesn't exist

### Supported Database Types

#### MySQL
- **Default Port**: 3306
- **Required Fields**: Host, Port, Username, Password, Database name
- **Example**: `localhost:3306` with username `root`

#### PostgreSQL
- **Default Port**: 5432
- **Required Fields**: Host, Port, Username, Password, Database name
- **Example**: `localhost:5432` with username `postgres`

#### SQLite
- **Required Fields**: Database file path
- **Example**: `/path/to/database.sqlite` or relative path like `database.sqlite`

#### SQL Server
- **Default Port**: 1433
- **Required Fields**: Host, Port, Username, Password, Database name
- **Example**: `localhost:1433` with Windows Authentication or SQL Authentication

## Examples

### Creating a MySQL Connection
```bash
$ php artisan db:maestro create

=== Create New Database Connection ===

Connection name: My MySQL DB
Database type: [mysql] MySQL
Database name: my_database
Host [localhost]: localhost
Port [3306]: 3306
Username: root
Password: [hidden]
Would you like to test the connection before saving? (yes/no) [no]: yes
Would you like to create the database if it doesn't exist? (yes/no) [no]: yes

Connection 'My MySQL DB' created successfully!
```

### Creating an SQLite Connection
```bash
$ php artisan db:maestro create

=== Create New Database Connection ===

Connection name: My SQLite DB
Database type: [sqlite] SQLite
Database name: my_database
Database file path: /path/to/my_database.sqlite
Would you like to test the connection before saving? (yes/no) [no]: yes
Would you like to create the database if it doesn't exist? (yes/no) [no]: yes

SQLite database created successfully!
Connection 'My SQLite DB' created successfully!
```

### Listing Connections
```bash
$ php artisan db:maestro list

Database Connections:

+----+-------------+--------+----------------+-------------+--------+
| ID | Name        | Type   | Host           | Database    | Status |
+----+-------------+--------+----------------+-------------+--------+
| 1  | My MySQL DB | MYSQL  | localhost:3306 | my_database | Active |
| 2  | My SQLite   | SQLITE | File-based     | my_database | Inactive|
+----+-------------+--------+----------------+-------------+--------+
```

## Configuration

The application uses Laravel's database configuration system. All connections are stored in the application's database and can be managed through the console interface.

### Environment Variables

For the application itself, you can configure the following in your `.env` file:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database-maestro.sqlite
```

## Security

- Passwords are stored securely in the database
- Connection testing is performed in isolated environments
- Input validation prevents SQL injection and other security issues
- Database creation uses proper SQL syntax for each database type

## Troubleshooting

### Common Issues

1. **Connection Failed**: 
   - Verify database server is running
   - Check credentials and permissions
   - Ensure firewall allows connections

2. **SQLite Path Issues**:
   - Use absolute paths for SQLite databases
   - Ensure the directory exists and is writable

3. **Permission Denied**:
   - Check database user permissions
   - Verify the application has write access to the database directory

### Getting Help

If you encounter issues:

1. Check the Laravel logs: `storage/logs/laravel.log`
2. Verify your database server is running
3. Test connections manually using database clients
4. Ensure all required PHP extensions are installed

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
