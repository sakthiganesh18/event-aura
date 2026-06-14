<?php 
    session_start();

    include("db.php");
    if(!isset($_SESSION['valid'])){
     header("Location: studentlogin.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants Interface</title>
    
    <!-- css style sheet -->
    <!-- <link rel="stylesheet" href="./assets/style/participantsui.css"> -->
    
    <!-- Font Awesome link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@100;300&display=swap');
        @import url('https://fonts.googleapis.com/css?family=Bungee');


/* universal selector */
*{
    font-family: 'Roboto',sans-serif;
    margin: 0;padding: 0;
    box-sizing: border-box;
    outline: none;border: none;
    text-decoration: none;
}
/* font styling */
html{
    font-size: 62.5%;
    overflow-x: hidden;
    scroll-behavior: smooth;
    scroll-padding-top: 7rem;
}
body {
    font-family: 'Roboto', sans-serif;
}
.btn
{
    color: #fff;
    padding: 8px 22px;
    background-color: #130f40;
    border: 2px solid #000;
    border-radius: 15px;
    text-decoration: none;
    font-weight: bold;
}
.btn:hover
{
    color: #fff;
    background-color: #ff7800;
    border: none;
}

/* navbar style start  */
.header
{
    position: sticky;
    top: 0;left: 0;right: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #eee;
    box-shadow: 0 .5rem 1rem rgba(0, 0, 0,.1);
    padding: 2rem 6rem;
}
.navbar a
{
    margin: 0 1rem;
    font-size: 2rem;
    color: #000;
    padding: 7px 18px;
    font-weight: 900;
    transition: 0.5s;
}
.navbar a:hover
{
    border: 2px solid #130f40;
    border-radius: 13px;
    font-weight: bold;
    color: #FFF;
    background: #130f40;
}
.header .auth-dropdown {
    position: relative;
    display: inline-block;
    margin-right: 30px;
    margin-left: 40px;
}
#menu-btn
{
    cursor: pointer;
    font-size: 2.5rem;
    display: none;
}
.btn:active
{
    transform: scale(0.98);
}

/* banner style start  */
.banner
{
    position: relative;
    margin: 0;padding: 0;
    width: 100%;
    height: 90vh;
    display: flex;
    background: url(stu-banner.jpg);
    background-size: cover;
    background-position: center;
}
.banner .content
{
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center; 
    width: 50%;
    margin-left: 350px;
}
.banner .content h1
{
    font-size: 30px;
    padding-top: 70px;
    margin-top: 100px;
    font-weight: 900;
}
.banner .content p
{
    font-size: 18px;
    padding-top: 15px;
}
.banner .content button
{
    margin-top: 15px;
    padding: 12px 40px;
    font-size: 16px;
}

/* media queries */
@media screen and(max-width:1200px){
    .header
    {
        padding: 2rem;
    }
}
@media screen and (max-width:980px) 
{
    html 
    {
        font-size: 55%;
    }
}
@media screen and (max-width:768px){
    #menu-btn
    {
        display: inline-block;
    }
    .navbar
    {
        position: absolute;
        top: 99%;left: 0;right: 0;
        border-top: 3px solid #000;
        background: #fff;
        clip-path: polygon(0 0,100% 0,100% 0,0 0);
        transition: .2s linear;
    }
    .navbar.active
    {
        clip-path: polygon(0 0,100% 0,100% 100%,0 100%);
    }
    .navbar a 
    {
        display: block;
        margin: 0;
        padding: 1.5rem 4rem;
    }
    .navbar .btn
    {
        display: block;
        margin: 10px 0;
        margin-bottom: 20px;
        margin-left:-8px;
    }
}

/* Registration form popup styles */
/* Your existing CSS styles would go here */

/* Registration form popup styles */
.registration-form-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    backdrop-filter: blur(4px);
    
}

.registration-form {
    background-color: white;
    padding: 2.5rem;
    border-radius: 12px;
    width: 90%;
    max-width: 550px;
    position: relative;
    margin-left: 520px;
    margin-top: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.registration-form h2 {
    margin-bottom: 2rem;
    text-align: center;
    color: #222;
    font-size: 2rem;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
}

.registration-form h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: linear-gradient(to right, #3498db, #2ecc71);
    border-radius: 2px;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.6rem;
    /* font-weight: 500; */
    color: #222222;
    font-weight: bold;
    font-size: 1.1rem; /* Increased label font size */
}

.form-group input, 
.form-group select {
    width: 100%;
    padding: 14px 15px; /* Slightly increased padding */
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1.2rem; /* Increased input field font size */
    transition: all 0.3s ease;
    background-color: #f9f9f9;
}

.form-group input::placeholder {
    font-size: 1.1rem; /* Increased placeholder font size */
    color: #aaa;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
    background-color: #fff;
}

.form-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    gap: 15px;
}

.form-buttons button {
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    font-size: 1.1rem; /* Increased button font size */
}

.form-buttons button[type="submit"] {
    background-color: #3498db;
    color: white;
    flex-grow: 1;
}

.form-buttons button[type="submit"]:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.form-buttons button[type="button"] {
    background-color: #f1f1f1;
    color: #555;
    font-size: 14px;
    font-weight: bold;
}

.form-buttons button[type="button"] {
    background-color: rgb(229, 220, 220);
    color:#222222;
}
.form-buttons button[type="button"]:hover {
    background-color: rgb(187, 183, 183);
}

.close-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: none;
    border: none;
    font-size: 1.3rem; /* Increased close button font size */
    cursor: pointer;
    color: #777;
    transition: color 0.3s ease;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background-color: #f5f5f5;
}

.close-btn:hover {
    color: #333;
    background-color: #e0e0e0;
}

/* Show the form */
.show {
    display: flex;
    animation: containerFadeIn 0.3s ease-out;
}

@keyframes containerFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Select dropdown arrow styling */
.form-group select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23777' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 15px center;
    padding-right: 40px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .registration-form {
        width: 95%;
        padding: 2rem 1.5rem;
    }
    
    .form-buttons {
        flex-direction: column-reverse;
        gap: 12px;
    }
    
    .form-buttons button {
        width: 100%;
    }
    
    .form-group label {
        font-size: 1.05rem;
    }
    
    .form-group input, 
    .form-group select {
        font-size: 1.15rem;
    }
}
/* Make sure the banner content is properly positioned */
.banner {
    position: relative;
}

.banner .content {
    margin-top: 15px;
}

.section {
    padding: 40px 20px;
    min-height: 80vh;
}

.schedule-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.schedule-container h1 {
    text-align: center;
    font-size: 3rem;
    margin-bottom: 40px;
    color: #130f40;
}

.schedule-grid {
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

.schedule-card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.schedule-card:hover {
    transform: translateY(-5px);
}

.schedule-card .time {
    color: #ff7800;
    font-size: 1.6rem;
    font-weight: bold;
    margin-bottom: 10px;
}

.schedule-card h3 {
    font-size: 1.8rem;
    margin-bottom: 10px;
    color: #130f40;
}

.schedule-card p {
    font-size: 1.4rem;
    color: #666;
    margin-bottom: 10px;
}

.schedule-card .venue {
    display: block;
    font-size: 1.3rem;
    color: #888;
    font-style: italic;
}

.schedule-section {
    min-height: 100vh;
    background: #f9f9f9;
    padding: 20px;
}

.schedule-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.title-with-back {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.title-with-back h1 {
    font-size: 9rem;
    color: #130f40;
}

.back-btn {
    background: #130f40;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1.6rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.back-btn:hover {
    background: #ff7800;
}

.schedule-table {
    width: 100%;
    overflow-x: auto;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    background: #fff;
}

.schedule-table table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    font-size: 1.4rem;
}

.schedule-table th,
.schedule-table td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.schedule-table th {
    background-color: #130f40;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 1.4rem;
    letter-spacing: 0.5px;
}

.schedule-table tr:hover {
    background-color: #f5f5f5;
}

.schedule-table td:first-child {
    color: #130f40;
    font-weight: bold;
    padding-left: 30px;
}

@media screen and (max-width: 768px) {
    .schedule-table {
        overflow-x: auto;
    }
    
    .schedule-table table {
        min-width: 800px;
    }
    
    .title-with-back {
        flex-direction: column;
        gap: 15px;
    }
    
    .title-with-back h1 {
        font-size: 2.5rem;
    }
}

/* Schedule page specific header */
.schedule-header {
    justify-content: space-between;
    padding: 2rem 6rem;
}

.schedule-header .btn {
    font-size: 1.6rem;
    padding: 8px 20px;
}

/* Hide main header when schedule is shown */
.schedule-section:not([style*="display: none"]) ~ .header {
    display: none;
}

/* Adjust schedule container spacing */
.schedule-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

/* Responsive adjustments */
@media screen and (max-width: 768px) {
    .schedule-header {
        padding: 2rem;
    }
}

/* Rules page styles */
.rules-section {
    min-height: 100vh;
    background: #f9f9f9;
    padding: 20px;
}

.rules-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
}

.rules-content {
    background: #fff;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}

.rules-list {
    list-style-position: inside;
    padding: 0;
    /* counter-reset: rule-counter; */
}

.rules-list ul {
    margin-bottom: 25px;
    padding: 20px;
    border-radius: 8px;
    background: #f8f9fa;
    transition: transform 0.3s ease;
    /* counter-increment: rule-counter; */
}

.rules-list ul:hover {
    transform: translateX(10px);
    background: #f0f0f0;
}

.rules-list ul::before {
    /* content: counter(rule-counter); */
    background: #130f40;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-weight: bold;
    font-size: 1.6rem;
}

.rules-list h1 {
    display: inline;
    color: #130f40;
    font-size: 2.5rem;
    margin-bottom: 30px;
    letter-spacing: 1px;
}

.rules-list li {
    margin-top: 10px;
    margin-left: 45px;
    color: #666;
    font-size: 1.4rem;
    line-height: 1.6;
    color: #000;
}

/* Responsive styles */
@media screen and (max-width: 768px) {
    .rules-container {
        padding: 10px;
    }

    .rules-content {
        padding: 20px;
    }

    .rules-list ul {
        padding: 15px;
    }

    .rules-list h3 {
        font-size: 1.6rem;
    }

    .rules-list p {
        font-size: 1.3rem;
        margin-left: 35px;
    }
}

.verify-form {
    max-width: 500px;
    margin: 0 auto;
}

.verify-form h2 {
    color: #130f40;
    font-size: 2.2rem;
    margin-bottom: 20px;
    text-align: center;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 1.6rem;
    color: #444;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    padding: 12px;
    font-size: 1.6rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    background: #f8f9fa;
}

.form-group input:focus {
    outline: none;
    border-color: #130f40;
    box-shadow: 0 0 0 2px rgba(19, 15, 64, 0.1);
}

.generate-btn {
    width: 100%;
    padding: 12px;
    font-size: 1.6rem;
    background: #130f40;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
    transition: background 0.3s ease;
}

.generate-btn:hover {
    background: #ff7800;
}


@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.attendance-sheet {
    margin-top: 30px;
}

/* Keep your existing attendance-box styles */

.certificate-section {
    min-height: 100vh;
    background: #f9f9f9;
    padding: 20px;
}

.certificate-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.certificate-content {
    background: #fff;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}

.certificate-preview {
    margin-top: 30px;
}

.certificate-box {
    background: #fff;
    border: 2px solid #130f40;
    border-radius: 10px;
    padding: 40px;
    text-align: center;
    margin-top: 20px;
    position: relative;
    overflow: hidden;
}

.certificate-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('path-to-your-watermark.png') center/contain no-repeat;
    opacity: 0.1;
    pointer-events: none;
}

.certificate-details h2 {
    color: #130f40;
    font-size: 3rem;
    margin-bottom: 30px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.cert-text {
    font-size: 1.6rem;
    color: #666;
    margin: 10px 0;
}

.participant-name {
    font-size: 2.4rem;
    color: #ff7800;
    font-weight: bold;
    margin: 20px 0;
}

.event-name {
    font-size: 2rem;
    color: #130f40;
    font-weight: bold;
    margin: 20px 0;
}

.cert-date {
    font-size: 1.4rem;
    color: #666;
    margin-top: 30px;
}

.certificate-actions {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

.download-btn {
    background: #130f40;
    color: white;
    padding: 12px 25px;
    border-radius: 5px;
    font-size: 1.6rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background 0.3s ease;
}

.download-btn:hover {
    background: #ff7800;
}

.download-btn i {
    font-size: 1.8rem;
}

@media (max-width: 768px) {
    .certificate-container {
        padding: 10px;
    }
    
    .certificate-content {
        padding: 20px;
    }
    
    .certificate-box {
        padding: 20px;
    }
    
    .certificate-details h2 {
        font-size: 2.4rem;
    }
    
    .participant-name {
        font-size: 2rem;
    }
    
    .event-name {
        font-size: 1.8rem;
    }
}

/* Certificate Display Page Styles */
.certificate-display-page {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: #f9f9f9;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    overflow-y: auto; /* Enable vertical scrolling for the whole page */
}

.certificate-display-container {
    flex: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    width: 100%;
    display: flex;
    flex-direction: column;
}

.certificate-header {
    display: flex;
    justify-content: flex-start;
    padding: 10px 0;
}

.certificate-header .back-btn {
    padding: 10px 20px;
    font-size: 1.6rem;
    border-radius: 5px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    color: #130f40;
    border: 1px solid #130f40;
}

.certificate-frame {
    margin: 20px 0 80px 0; /* Added bottom margin for download button */
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
}

.certificate-border {
    border: 2px solid #130f40;
    padding: 40px;
    background: #fff;
    width: 100%;
    max-width: 900px;
    margin: auto;
    position: relative;
}

.certificate-details {
    text-align: center;
}

.cert-logo img {
    height: 60px;
    margin: 15px 0;
}

.certificate-details h2 {
    color: #130f40;
    font-size: clamp(2.5rem, 4vw, 3.5rem);
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.cert-text {
    font-size: clamp(1.4rem, 2vw, 1.8rem);
    color: #666;
    margin: 10px 0;
}

.participant-name {
    font-size: clamp(2rem, 3vw, 3rem);
    color: #ff7800;
    font-weight: bold;
    margin: 15px 0;
}

.event-name {
    font-size: clamp(1.8rem, 2.5vw, 2.4rem);
    color: #130f40;
    font-weight: bold;
    margin: 15px 0;
}

.cert-signatures {
    display: flex;
    justify-content: space-around;
    margin-top: 40px;
    gap: 20px;
}

.signature {
    text-align: center;
}

.signature img {
    height: 50px;
    margin-bottom: 10px;
}

.signature p {
    font-size: 1.4rem;
    color: #666;
}

/* Fixed Download Button */
.download-button-container {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: white;
    padding: 15px;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    z-index: 1001;
}

.download-btn {
    background: #130f40;
    color: white;
    padding: 12px 30px;
    border-radius: 5px;
    font-size: 1.6rem;
    cursor: pointer;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: background 0.3s ease;
}

.download-btn:hover {
    background: #ff7800;
}

.download-btn i {
    font-size: 1.8rem;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .certificate-display-container {
        padding: 10px;
    }

    .certificate-frame {
        margin-bottom: 100px; /* Increased bottom margin for mobile */
        padding: 10px;
    }

    .certificate-border {
        padding: 20px;
        min-width: 320px; /* Minimum width for mobile */
    }

    .certificate-details {
        width: 100%;
    }

    .cert-signatures {
        flex-direction: column;
        gap: 30px;
    }

    .signature img {
        height: 40px;
    }

    .download-button-container {
        padding: 10px;
    }

    .download-btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .certificate-frame {
        padding: 10px;
    }

    .certificate-border {
        padding: 15px;
    }

    .certificate-details h2 {
        margin-bottom: 15px;
    }

    .cert-logo img {
        height: 40px;
    }
}

/* Verification Success Message Styles */
.verification-success {
    position: fixed;
    top: 20px;
    right: 20px;
    width: 300px;
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 9999;
    animation: slideIn 0.5s ease-out;
}

.success-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.success-content i {
    font-size: 24px;
    color: #28a745;
}

.success-content h3 {
    font-size: 16px;
    color: #130f40;
    margin: 0;
}

.success-content p {
    font-size: 14px;
    color: #666;
    margin: 0;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(100px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Loading animation */
.success-content p::after {
    content: '';
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { content: ''; }
    25% { content: '.'; }
    50% { content: '..'; }
    75% { content: '...'; }
}

/* Add smooth scrolling to the page */
html {
    scroll-behavior: smooth;
}

/* Add scrollbar styling */
.certificate-display-page::-webkit-scrollbar {
    width: 8px;
}

.certificate-display-page::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.certificate-display-page::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.certificate-display-page::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Certificate Verification Page Styles */
.certificate-verify-page {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: #f9f9f9;
    z-index: 1000;
    overflow-y: auto;
}

.verify-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
}

.title-with-back {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.title-with-back h1 {
    font-size: 2.8rem;
    color: #130f40;
}

.verify-box {
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.verify-content {
    padding: 30px;
}

.verify-content h2 {
    font-size: 2rem;
    color: #130f40;
    margin-bottom: 25px;
    text-align: center;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 1.6rem;
    color: #444;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    font-size: 1.6rem;
    border: 2px solid #eee;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.form-group input:focus {
    border-color: #130f40;
    background: #fff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(19, 15, 64, 0.1);
}

.verify-btn {
    width: 100%;
    padding: 14px;
    font-size: 1.6rem;
    background: #130f40;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    margin-top: 30px;
}

.verify-btn:hover {
    background: #ff7800;
    transform: translateY(-2px);
}

.verify-btn i {
    font-size: 1.8rem;
}

/* Back Button Style */
.back-btn {
    padding: 8px 15px;
    font-size: 1.4rem;
    color: #130f40;
    background: white;
    border: 2px solid #130f40;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.back-btn:hover {
    background: #130f40;
    color: white;
}


/* Success Message Animation */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Add or update these styles
.feedback-success {
    position: fixed;
    top: 20px;
    right: 20px;
    width: 300px;
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 9999;
    animation: slideIn 0.5s ease-out;
}

.feedback-success .success-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.feedback-success i {
    font-size: 24px;
    color: #28a745;
}

.feedback-success h3 {
    font-size: 16px;
    color: #130f40;
    margin: 0;
}

.feedback-success p {
    font-size: 14px;
    color: #666;
    margin: 0;
} */

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(100px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Feedback Page Styles */
.feedback-page {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: #f9f9f9;
    z-index: 1000;
    overflow-y: auto;
}

.feedback-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
}

.feedback-box {
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    margin: 20px 0 40px 0;
}

.feedback-content {
    padding: 25px;
}

.feedback-content h2 {
    font-size: 2.2rem;
    color: #130f40;
    margin-bottom: 25px;
    text-align: center;
}

/* Form Styles */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 1.5rem;
    color: #444;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    font-size: 1.4rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

/* Submit Button */
.submit-btn {
    width: 100%;
    padding: 12px;
    font-size: 1.6rem;
    background: #130f40;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    margin-top: 20px;
}

.submit-btn:hover {
    background: #ff7800;
}

/* Success Message Styles
.feedback-success {
    position: fixed;
    top: 20px;
    right: 20px;
    width: 280px;
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 9999;
    animation: slideIn 0.5s ease-out;
}

.success-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.success-content i {
    font-size: 24px;
    color: #28a745;
}

.success-content h3 {
    font-size: 16px;
    color: #130f40;
    margin: 0;
}

.success-content p {
    font-size: 14px;
    color: #666;
    margin: 0;
    text-align: center;
} */

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(100px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Responsive Styles */
@media (max-width: 768px) {
    .feedback-container {
        padding: 15px;
    }

    .feedback-content {
        padding: 20px;
    }

    .feedback-content h2 {
        font-size: 2rem;
    }

    .form-group label {
        font-size: 1.4rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        font-size: 1.3rem;
        padding: 10px;
    }

    .rating label {
        font-size: 2.2rem;
    }

    .submit-btn {
        padding: 10px;
        font-size: 1.4rem;
    }

    .feedback-success {
        width: calc(100% - 30px);
        top: 15px;
        right: 15px;
        padding: 12px;
    }
}

@media (max-width: 480px) {
    .feedback-content h2 {
        font-size: 1.8rem;
    }

    .rating {
        gap: 10px;
    }

    .rating label {
        font-size: 2rem;
    }

    .success-content i {
        font-size: 20px;
    }

    .success-content h3 {
        font-size: 14px;
    }

    .success-content p {
        font-size: 12px;
    }
}
.auth-dropdown a:hover{
    background: #4CAF50;
    border-color: #4CAF50;
}
    </style>
</head>
<body>
    
    <!-- header section start -->
    <header class="header">
        <?php
            $clgid = $_SESSION['studentname'];
            $clgquery = mysqli_query($con,"SELECT * FROM participants WHERE Studentname='$clgid'");

            while($clgresult = mysqli_fetch_assoc($clgquery)){
                $clgeventname = $clgresult['Studentname'];
            }
            ?>
            <?php
            $clgsquery = mysqli_query($con,"SELECT * FROM user WHERE Eventname='XTREME'");
            while($clgsresult = mysqli_fetch_assoc($clgsquery)){
                $clgeventsname = $clgsresult['Eventname'];
            }
        ?>
        <a href="#" class="logo" style="font-weight: bold;font-size: 30px;letter-spacing: 1px;color: #130f40;font-family: 'Bungee',sans-serif;"><?php echo $clgeventsname ?></a>
        <nav class="navbar">
            <a href="#" onclick="showSchedule()">Schedule</a>
            <a href="#" onclick="showRules()">Rules</a>
            <a href="#" onclick="showCertificate()">Certificate</a>
            <a href="#" onclick="showFeedback()">Feedback</a>
            <div class="auth-dropdown">
                <a href="php/logout.php" class="btn" style="color: #fff;font-size: 15px;padding: 10px 30px; ">
                     Logout
                </a>
            </div>
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>
    </header>
    <!-- header section end -->
    
    <!-- banner section start -->
    <div class="banner" id="homePage">
        <div class="content" id="content">
            <h1>Hello <b><?php echo $clgeventname ?></b></h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae asperiores nisi, explicabo veritatis odio impedit sed molestiae, laborum, voluptate inventore cum ab eius ipsum. Cumque doloribus accusantium laboriosam autem ex.</p>
            <button class="btn" id="register-btn" onclick="showRegisterform()">Register Event</button>
        </div>
        <!-- Registration Form Popup -->
        <div class="registration-form-container" id="registration-popup">
        <div class="registration-form">
            <button class="close-btn" id="close-form" onclick="closeform()"><i class="fas fa-times"></i></button>
            <h2>Event Registration</h2>
            <form id="event-registration-form" method="post">
                <div class="form-group">
                    <label for="studentname">Student Name</label>
                    <input type="text" id="studentname" name="studentname" placeholder="Enter your full name">
                </div>
                <div class="form-group">
                    <label for="department">Department Name</label>
                    <input type="text" id="department" name="department" placeholder="e.g., Computer Science, Electrical Engineering">
                </div>                
                <div class="form-group">
                    <label for="college">College Name</label>
                    <input type="text" id="college" name="college" placeholder="Enter your college/university name">
                </div>           
                <div class="form-group">
                    <label for="email">Email ID</label>
                    <input type="email" id="email" name="email" placeholder="youremail@example.com">
                </div>
                <div class="form-group">
                    <label for="phoneno">Phone Number</label>
                    <input type="text" id="phoneno" name="phoneno" placeholder="Enter your Phone Number">
                </div>
                <div class="form-group">
                    <label for="eventtype">Select Event</label>
                    <select id="eventtype" name="eventtype">
                        <option value="">-- Select an Event --</option>
                        <?php
                            include("php/config.php");
                                $eventquery = "SELECT Eventname FROM `events`";
                                $eventresult = mysqli_query($db, $eventquery);
                                $eventnumrows = mysqli_num_rows($eventresult);
                                if($eventnumrows>0)
                                {
                                    while ($eventrows = mysqli_fetch_assoc($eventresult)) {
                                        echo '<option value="' . $eventrows['Eventname'] . '">' . $eventrows['Eventname'] . '</option>';
                                    }
                                }else
                                {
                                    echo 'No records found';
                                }
                        ?>
                    </select>
                </div>
                <div class="form-buttons">
                    <button type="button" class="btn" id="cancel-btn" onclick="closeform()">Cancel</button>
                    <input type="submit" class="btn" name="register" value="Submit Registration" style="margin-right: 20px;background: #2980B9;border: none;padding: 10px 120px;cursor: pointer;color: #fff;font-size: 14px;letter-spacing: 1px;">
                </div>
            </form>
            <?php  
            include("php/config.php");
            if(isset($_POST['register'])){
                $Studentname = $_POST['studentname'];
                $Department = $_POST['department'];
                $College = $_POST['college'];
                $Email = $_POST['email'];
                $Phoneno = $_POST['phoneno'];
                $Event = $_POST['eventtype'];

                if(empty($Studentname) || empty($Department) || empty($College) || empty($Email) || empty($Phoneno) || empty($Event))
                {
                    echo "<script>alert('Registration failed. Please fill the option...!')</script>";
                }
                else
                {
                    mysqli_query($db, "INSERT INTO `registration`(Studentname, Departmentname, Collegename, Email, Phonenumber, Event) VALUES('$Studentname', '$Department', '$College', '$Email', '$Phoneno', '$Event')") or die('query failed');
                    echo "<script>alert('Registration Successfully Completed...!')</script>";
                }
            }
            
            ?>
        </div>
    </div>
    </div>
    <!-- banner section end  -->
    
    <!-- Schedule section -->
    <section id="schedulePage" class="schedule-section" style="display: none;">
        <div class="schedule-container">
            <div class="title-with-back">
                <h1 style="font-size: 5rem;margin-left: 400px;margin-top: 40px;font-family: 'Beatrix Antiqua', sans-serif;">Event Schedule</h1>
                <button class="back-btn" onclick="showHome()">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
            </div>
            <div class="schedule-table">
            <?php
                include("php/config.php");

                $query = "SELECT ID,Eventname,Eventorganizer,Eventcode,Eventdate,Eventlocation,Eventstartingtime,Eventendingtime,Maximumparticipants FROM `events`";

                $result = mysqli_query($db, $query);
                $numrow = mysqli_num_rows($result);
                if($numrow>0)
                {
                    echo '<table class="eventresult">';
                    echo '<tr>';
                    echo '<th>S.NO</th>';
                    echo '<th>Event Name</th>';
                    echo '<th>Event Organizer</th>';
                    echo '<th>Event Code</th>';
                    echo '<th>Event Date</th>';
                    echo '<th>Event Location</th>';
                    echo '<th>Starting Time</th>';
                    echo '<th>Ending Time</th>';
                    echo '<th>Maximum Participants</th>';
                    echo '</tr>';
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $row['ID'] . '</td>';
                        echo '<td>' . $row['Eventname'] . '</td>';
                        echo '<td>' . $row['Eventorganizer'] . '</td>';
                        echo '<td>' . $row['Eventcode'] . '</td>';
                        echo '<td>' . $row['Eventdate'] . '</td>';
                        echo '<td>' . $row['Eventlocation'] . '</td>';
                        echo '<td>' . $row['Eventstartingtime'] . '</td>';
                        echo '<td>' . $row['Eventendingtime'] . '</td>';
                        echo '<td>' . $row['Maximumparticipants'] . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';

                }else{
                    echo 'Record not found';
                }
            ?>
            </div>
        </div>
    </section>
    
    <!-- Rules section -->
    <section id="rulesPage" class="rules-section" style="display: none;">
        <div class="rules-container">
            <div class="title-with-back">
                <h1 style="font-size: 4rem;margin-left: 400px;font-family: 'Beatrix Antiqua', sans-serif;">Event Rules</h1>
                <button class="back-btn" onclick="showHome()">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
            </div>
            <div class="rules-content">
                <div class="rules-list">
                    
                    <?php
                        include("php/config.php");
                        $rulesquery = "SELECT Eventname,Topicname,Timeduration,No_of_participants,Prelims FROM `rules`";
                        $rulesresult = mysqli_query($db, $rulesquery);
                        $numrows = mysqli_num_rows($rulesresult);
                        if($numrows>0)
                        {
                            while ($rows = mysqli_fetch_assoc($rulesresult)) {
                                echo '<ul>';
                                echo '<h1>' . $rows['Eventname'] . '</h1><br><br>';
                                echo '<li>Topic Name :  '.$rows['Topicname'].'</li>';
                                echo '<li>Time Duration :  '.$rows['Timeduration'].'</li>';
                                echo '<li>No. of Participants :  '.$rows['No_of_participants'].'</li>';
                                echo '<li>Prelims :  '.$rows['Prelims'].'</li>';
                                echo '</ul>';
                            }
                        }else
                        {
                            echo 'No records found';
                        }
                    ?>
                </div>
            </div>
        </div>
    </section>
    
    
    
    <!-- Certificate Verification Section -->
    <section id="certificatePage" class="certificate-verify-page" style="display: none;">
        <div class="verify-container">
        <div class="title-with-back">
                <h1 style="font-size: 4rem;font-family: 'Beatrix Antiqua', sans-serif;">Download Certificate</h1>
                <button class="back-btn" onclick="showHomesection()">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
            </div>
            <div class="verify-box">
                <div class="verify-content">
                    <h2>Enter Your Details</h2>
                    <form id="certificateVerifyForm" method="post" onsubmit="DisplayCertificate()">
                    <div class="form-group">
                    <label for="event-type">Select Event</label>
                    <select id="selectEvent" name="selectEvent">
                        <option value="">-- Select an Event --</option>
                        <?php
                             include("php/config.php");

                                $eventquery = "SELECT Eventname FROM `events`";

                                $eventresult = mysqli_query($db, $eventquery);
                                $eventnumrows = mysqli_num_rows($eventresult);
                                if($eventnumrows>0)
                                {
                                    while ($eventrows = mysqli_fetch_assoc($eventresult)) {
                                        // echo '<ul>';
                                        echo '<option value="' . $eventrows['Eventname'] .                          '">' . $eventrows['Eventname'] . '</option>';
                                        // echo '</ul>';
                                    }
                                }else
                                {
                                    echo 'No records found';
                                }
                            ?>
                    </select>
                </div>
                        <div class="form-group">
                            <label for="certEventCode">Event Code</label>
                            <input type="text" id="certEventCode" name="certEventCode"
                                   placeholder="Enter Event code" >
                        </div>
                        <div class="form-group">
                            <label for="certParticipantName">Participant Name</label>
                            <input type="text" id="certParticipantName" name="certParticipantName" 
                                   placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label for="certParticipantclgname">Participant College Name</label>
                            <input type="text" id="certParticipantclgname" name="certParticipantclgname" 
                                   placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                        <label for="certificateType">Certificate Type</label>
                        <select id="certificateType" name="certificateType">
                            <option value="">Choose an Type</option>
                            <option value="Participated">Participated</option>
                            <option value="Completed">Completed</option>
                            <option value="Won 1st Prize">Won 1st Prize</option>
                            <option value="Won 2nd Prize">Won 2nd Prize</option>
                            <option value="Won 3rd Prize">Won 3rd Prize</option>
                        </select>
                    </div>  
                        <button type="submit" class="verify-btn" onclick="document.getElementById('downloadcertificate').style.display='block'">
                            <i class="fas fa-search"></i> Verify & Get Certificate
                        </button> 
                    </form>
                </div>
            </div>
        </div>
        <div id="downloadcertificate" style="width: 300px;height:300px;display: none;background: #000;position: relative;">
        </div>
    </section>
    
    
    <!-- Feedback Section -->
    <section id="feedbackPage" class="feedback-page" style="display: none;">
        <div class="feedback-container">
            <div class="title-with-back">
                <h1>Event Feedback</h1>
                <button class="back-btn" onclick="showHome()">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
            </div>
            
            <div class="feedback-box">
                <div class="feedback-content">
                    <h2>Share Your Experience</h2>
                    <form id="feedbackForm" method="post">
                        <div class="form-group">
                            <label for="feedbackName">Your Name</label>
                            <input type="text" id="feedbackName"  
                                   placeholder="Enter your full name" name="name">
                        </div>
                        <div class="form-group">
                            <label for="feedbackclgName">Your College Name</label>
                            <input type="text" id="feedbackclgName"  
                                   placeholder="Enter your college name" name="clgname">
                        </div>

                        <div class="form-group">
                    <label for="event-type">Select Event</label>
                    <select id="selectEvent" name="selectEvent" required>
                        <option value="">-- Select an Event --</option>
                        <?php
                             include("php/config.php");

                                $eventquery = "SELECT Eventname FROM `events`";

                                $eventresult = mysqli_query($db, $eventquery);
                                $eventnumrows = mysqli_num_rows($eventresult);
                                if($eventnumrows>0)
                                {
                                    while ($eventrows = mysqli_fetch_assoc($eventresult)) {
                                        // echo '<ul>';
                                        echo '<option value="' . $eventrows['Eventname'] .                          '">' . $eventrows['Eventname'] . '</option>';
                                        // echo '</ul>';
                                    }
                                }else
                                {
                                    echo 'No records found';
                                }
                            ?>
                    </select>
                </div>
                        <div class="form-group">
                            <label for="feedbackContent">Your Feedback</label>
                            <textarea id="feedbackContent" rows="5"  
                                      placeholder="Please share your thoughts about the event..." name="feedbacks"></textarea>
                        </div>
                            <input type="submit" value="Submit Feedbacks" class="submit-btn" name="send" >
                        
                    </form>
                </div>
            </div>
        </div>
    </section>
    <?php 
            //  Feedback Form Backend code

        if(isset($_POST['send'])){
            $Name = $_POST['name'];
            $Clgname = $_POST['clgname'];
            $Eventname = $_POST['eventname'];
            $Feedbacks = $_POST['feedbacks'];

            if(empty($Name) || empty($Clgname) || empty($Eventname) || empty($Feedbacks))
            {
                echo "<script>alert('Feedbacks Sended failed. Please fill the option...!')</script>";
            }
            else
            {
                mysqli_query($db, "INSERT INTO `feedbacks`(Participant_Name, College_name, Event_name, Feedbacks) VALUES('$Name', '$Clgname', '$Eventname', '$Feedbacks')") or die('query failed');
                echo "<script>alert('Feedbacks Successfully Sended...!')</script>";
            }
        }

    ?>
    
    <!-- custom js file  -->
    <script src="parscript.js"></script>
</body>
</html>