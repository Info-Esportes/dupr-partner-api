# Contributing to DUPR Partner API

Thank you for considering contributing to DUPR Partner API! We appreciate your time and effort.

## How to Contribute

### Reporting Bugs

Before creating bug reports, please check existing issues to avoid duplicates. When you create a bug report, include as many details as possible:

- **Use a clear and descriptive title**
- **Describe the exact steps to reproduce the problem**
- **Provide specific examples** (code snippets, test cases)
- **Describe the behavior you observed** and what you expected
- **Include your environment details** (PHP version, OS, etc.)

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion:

- **Use a clear and descriptive title**
- **Provide a detailed description** of the suggested enhancement
- **Explain why this enhancement would be useful**
- **Provide examples** of how the enhancement would be used

### Pull Requests

1. **Fork the repository** and create your branch from `develop`
2. **Make your changes** with clear, descriptive commit messages
3. **Add tests** for any new functionality
4. **Ensure all tests pass** (`composer test`)
5. **Run static analysis** (`composer phpstan`)
6. **Update documentation** if needed
7. **Submit a pull request** to the `develop` branch

#### Pull Request Guidelines

- Follow the existing code style
- Write clear commit messages
- Keep pull requests focused on a single feature or fix
- Update the README.md if needed
- Add tests for new features
- Ensure backward compatibility

#### Commit Message Format

```
<type>: <subject>

<body>

<footer>
```

Types:
- **feat**: A new feature
- **fix**: A bug fix
- **docs**: Documentation changes
- **style**: Code style changes (formatting, etc.)
- **refactor**: Code refactoring
- **test**: Adding or updating tests
- **chore**: Maintenance tasks

Example:
```
feat: add support for tournament brackets API

- Add TournamentResource class
- Implement getBrackets method
- Add tests for tournament functionality

Closes #123
```

## Development Setup

1. Clone your fork:
```bash
git clone git@github.com:your-username/dupr-partner-api.git
cd dupr-partner-api
```

2. Install dependencies:
```bash
composer install
```

3. Run tests:
```bash
composer test
```

4. Run static analysis:
```bash
composer phpstan
```

## Code Style

- Follow PSR-12 coding standard
- Use type hints for parameters and return types
- Add PHPDoc blocks for complex methods
- Keep methods focused and single-purpose

## Testing

- Write unit tests for new features
- Ensure all tests pass before submitting PR
- Aim for high code coverage

## Questions?

Feel free to open an issue for any questions or concerns.

## License

By contributing, you agree that your contributions will be licensed under the MIT License.
