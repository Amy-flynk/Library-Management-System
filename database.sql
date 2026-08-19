CREATE TABLE Library_Branch (
    branch_id INT AUTO_INCREMENT PRIMARY KEY,
    branch_name VARCHAR(100) NOT NULL,
    location VARCHAR(150) NOT NULL
);

CREATE TABLE Publisher (
    publisher_id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_name VARCHAR(100) NOT NULL,
    address VARCHAR(150),
    phone VARCHAR(20)
);

CREATE TABLE Category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE Author (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(100) NOT NULL
);

CREATE TABLE Book (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    edition VARCHAR(50),
    year_published YEAR,
    total_copies INT NOT NULL,
    available_copies INT NOT NULL,
    publisher_id INT,
    category_id INT,
    branch_id INT,
    FOREIGN KEY (publisher_id) REFERENCES Publisher(publisher_id),
    FOREIGN KEY (category_id) REFERENCES Category(category_id),
    FOREIGN KEY (branch_id) REFERENCES Library_Branch(branch_id)
);

CREATE TABLE Member (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(150),
    date_joined DATE NOT NULL,
    branch_id INT,
    FOREIGN KEY (branch_id) REFERENCES Library_Branch(branch_id)
);

CREATE TABLE Librarian (
    librarian_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    branch_id INT,
    FOREIGN KEY (branch_id) REFERENCES Library_Branch(branch_id)
);

CREATE TABLE Borrow_Transaction (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    librarian_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status VARCHAR(20) NOT NULL,
    FOREIGN KEY (member_id) REFERENCES Member(member_id),
    FOREIGN KEY (book_id) REFERENCES Book(book_id),
    FOREIGN KEY (librarian_id) REFERENCES Librarian(librarian_id)
);

CREATE TABLE Fine (
    fine_id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    paid_status VARCHAR(20) NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES Borrow_Transaction(transaction_id)
);

INSERT INTO Library_Branch (branch_name, location)
VALUES ('Main Branch', 'Campus Library');

INSERT INTO Publisher (publisher_name, address, phone)
VALUES 
('Pearson', 'New York', '1234567890'),
('McGraw Hill', 'California', '2345678901');

INSERT INTO Category (category_name)
VALUES ('Database'), ('Programming'), ('Networking');

INSERT INTO Author (author_name)
VALUES ('Abraham Silberschatz'), ('Ramez Elmasri');

INSERT INTO Book (title, isbn, edition, year_published, total_copies, available_copies, publisher_id, category_id, branch_id)
VALUES
('Database System Concepts', '9780073523323', '6th', 2011, 10, 10, 2, 1, 1),
('Fundamentals of Database Systems', '9780133970777', '7th', 2016, 8, 8, 1, 1, 1),
('Computer Networks', '9780132126953', '5th', 2010, 6, 6, 1, 3, 1);

INSERT INTO Member (full_name, email, phone, address, date_joined, branch_id)
VALUES
('John Smith', 'john@gmail.com', '5551112222', 'Riverside', '2026-04-01', 1),
('Mary Johnson', 'mary@gmail.com', '5553334444', 'Moreno Valley', '2026-04-02', 1);

INSERT INTO Librarian (full_name, email, phone, username, password, branch_id)
VALUES ('Admin User', 'admin@library.com', '5559990000', 'admin', 'admin123', 1);