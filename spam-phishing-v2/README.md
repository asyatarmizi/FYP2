# Web-Based Spam & Phishing Detection System

A comprehensive web-based system for detecting spam and phishing emails using content analysis, URL detection, and risk scoring.

## Features

- **AI-Powered Analysis**: Uses Ollama (LLM) for intelligent email analysis
- **Automatic Email Parsing**: Automatically extracts subject, sender, and body from raw email content
- **Email Content Analysis**: Detects suspicious keywords and patterns
- **URL Analysis**: Identifies suspicious URLs, shortened links, and malicious domains
- **Sender Analysis**: Analyzes sender email patterns and authenticity
- **Risk Scoring**: Provides a 0-100 risk score with classification (Safe, Suspicious, Phishing)
- **Analysis History**: View and manage past email analyses
- **Modern UI**: Beautiful, aesthetic interface built with Tailwind CSS and modern design patterns
- **Simple Interface**: Just paste email content - no need to fill multiple fields

## Requirements

- PHP 7.4 or higher (with cURL extension)
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or PHP built-in server
- Ollama installed and running (optional, but recommended for AI analysis)
- Modern web browser

### Installing Ollama (Optional but Recommended)

1. Download Ollama from https://ollama.ai
2. Install and start Ollama service
3. Pull a model (e.g., `ollama pull llama3.2` or `ollama pull mistral`)
4. The system will automatically use Ollama if available, or fall back to rule-based analysis

## Installation

1. **Clone or download the project** to your web server directory (e.g., `C:\laragon\www\email_ai`)

2. **Create the database**:
   - Open phpMyAdmin or MySQL command line
   - Import the `database/schema.sql` file to create the database and tables
   - Or run: `mysql -u root -p < database/schema.sql`

3. **Configure database connection** (if needed):
   - Edit `config/database.php` to match your MySQL credentials
   - Default settings:
     - Host: localhost
     - User: root
     - Password: (empty)
     - Database: email_security_db

4. **Configure Ollama** (optional):
   - Edit `config/config.php` if Ollama is not running on localhost:11434
   - Change `OLLAMA_URL` and `OLLAMA_MODEL` if needed
   - If Ollama is not available, the system will use rule-based analysis

4. **Start the web server**:
   
   Using PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
   
   Or use your existing web server (Laragon, XAMPP, etc.)

5. **Access the application**:
   - Open your browser and go to: `http://localhost:8000` (or your configured URL)

## Usage

1. **Analyze an Email**:
   - Go to the main page
   - Paste the email content (including headers, subject, sender, and body if available)
   - Click "Analyze Email"
   - The system automatically extracts all information and analyzes using AI (if Ollama is available)
   - View the results including risk score, classification, and detailed analysis

2. **View History**:
   - Click "History" in the navigation menu
   - View all past analyses
   - Click "View" on any analysis to see full details

## Detection Methods

The system uses multiple detection methods:

1. **AI-Powered Analysis** (if Ollama is available):
   - Uses Large Language Models to understand email context and intent
   - Provides intelligent threat detection and analysis summaries
   - Combines with rule-based analysis for comprehensive results

2. **Rule-Based Analysis**:
   - **Keyword Detection**: Checks for common phishing and spam keywords
   - **URL Analysis**: Identifies URL shortening services, suspicious TLDs, and IP addresses in URLs
   - **Sender Analysis**: Validates sender email patterns and checks for mismatches
   - **Urgency Detection**: Flags emails with excessive urgency indicators
   - **Grammar/Structure Analysis**: Detects poor grammar and unusual email structure

## Risk Scoring

- **0-29**: Safe
- **30-59**: Suspicious
- **60-100**: Phishing

## Project Structure

```
email_ai/
├── api/
│   └── analyze.php          # API endpoint for email analysis
├── classes/
│   └── EmailAnalyzer.php    # Main analysis logic
├── config/
│   └── database.php         # Database configuration
├── database/
│   └── schema.sql           # Database schema
├── index.php                # Main analysis page
├── history.php              # Analysis history page
└── README.md                # This file
```

## Technologies Used

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, JavaScript, Tailwind CSS
- **Icons**: Font Awesome

## Security Notes

- This is an educational/demonstration system
- For production use, implement proper input validation and sanitization
- Consider adding rate limiting to prevent abuse
- Implement user authentication if needed
- Use prepared statements (already implemented) to prevent SQL injection

## Future Enhancements

- Machine learning-based detection
- Email attachment analysis
- Real-time email integration
- User authentication and accounts
- Email templates and examples
- Advanced pattern learning

## License

This project is provided as-is for educational purposes.


