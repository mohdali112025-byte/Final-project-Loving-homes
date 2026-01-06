<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Loving Homes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <img src="logo 3.png" alt="Logo">
                LOVING HOMES
            </div>

            <!-- Hamburger toggle -->
            <input type="checkbox" id="menu-toggle">
            <label for="menu-toggle" class="menu-icon">&#9776;</label>

            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="facilities.html">Facilities</a></li>
                <li><a href="packages.html">Packages</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="login.php">Admin</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Get In Touch</h1>
        <p>Have a question or want to book a stay for your dog? Fill out the form below, and a
         member of our team will
         get back to you as soon as possible.</p>
        <form action="process-booking.php" method="post">
            <div class="form-group">
                <label for="name">Your Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Your Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone">
            </div>

            <div class="form-group">
                <label for="dog_name">Dog Name:</label>
                <input type="text" id="dog_name" name="dog_name">
            </div>
            
                <div class="form-group">
                    <label for="package">Package:</label>
                    <select id="package" name="package">
                        <option value="">Select Package</option>
                        <option value="Basic">Basic</option>
                        <option value="Premium">Premium</option>
                        <option value="Luxury">Luxury</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="checkin_date">Check-in Date:</label>
                    <input type="date" id="checkin_date" name="checkin_date">
                </div>

                <div class="checkbox">
                    <label>
                        <input type="checkbox" name="newsletter" value="Yes">
                        Subscribe to newsletter
                    </label>
                </div>
            


            <div class="form-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject">
            </div>
            <div class="form-group">
                <label for="message">Your Message:</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
        <section>
            <h2>Other Ways to Reach Us</h2>
            <p><strong>Phone:</strong> +960 123-4567</p>
            <p><strong>Email:</strong> info@pawsuites.mv</p>
            <p><strong>Address:</strong> Furry Friend's Lane, MalÃ©, Hong Kong</p>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Loving Homes. All rights reserved.</p>
    </footer>
</body>

</html>