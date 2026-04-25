-- SQL Script to create contact_submissions table for MS SQL Server
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'contact_submissions')
BEGIN
    CREATE TABLE ContactSubmissions (
        id INT IDENTITY(1,1) PRIMARY KEY,
        name NVARCHAR(255) NOT NULL,
        email NVARCHAR(255) NOT NULL,
        phone NVARCHAR(20),
        subject NVARCHAR(255),
        message NVARCHAR(MAX),
        submitted_at DATETIME DEFAULT GETDATE()
    );
END
GO
