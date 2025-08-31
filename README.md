# Job Portal

A PHP-based job portal with three modules — **Recruiter**, **Candidate**, and **Admin** — allowing job posting, applications, interview scheduling, email notifications (via PHPMailer), and feedback exchange between recruiters and candidates.

---

## Features

- **Recruiter**
  - Create and manage job postings
  - View and shortlist candidates
  - Update application status (Applied → Shortlisted → Interview)
  - Contact candidates via email (PHPMailer)
  - Provide feedback to candidates

- **Candidate**
  - Browse and apply to jobs
  - Track application status in real time
  - Receive email notifications for status updates
  - Provide feedback to recruiters

- **Admin**
  - Manage recruiters and candidates (approve/delete)
  - Monitor and remove job postings
  - Oversee platform activity

---

## Requirements

- PHP >= 7.4
- MySQL / MariaDB
- Apache or Nginx (or any web server with PHP support)
- [PHPMailer](https://github.com/PHPMailer/PHPMailer) (included in `src/mail` or via Composer)
- A Google/Gmail [App Password](https://support.google.com/accounts/answer/185833) (if using Gmail for sending emails)

---

## License

This project is released under the MIT License. You’re free to use, modify, and distribute it.

## Author

- **Haroon Bin Umair** – [LinkedIn](https://www.linkedin.com/in/haroon-bin-umair-61ba39327/)