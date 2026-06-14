// Add this to your script.js file

document.addEventListener('DOMContentLoaded', function() {
    // Get the registration form and success message elements
    // const registrationForm = document.getElementById('event-registration-form');
    // const registrationPopup = document.getElementById('registration-popup');
    // const successMessage = document.getElementById('success-message');
    // const closeSuccessBtn = document.querySelector('.close-success');
    // const registerBtn = document.getElementById('register-btn');
    // const closeFormBtn = document.getElementById('close-form');
    // const cancelBtn = document.getElementById('cancel-btn');
    
    // Hide success message initially (in case the CSS doesn't load)
    // successMessage.style.display = 'none';
    
    // Open registration form when register button is clicked
    // registerBtn.addEventListener('click', function() {
    //     registrationPopup.style.display = 'flex';
    // });
    
    // Close registration form when close button is clicked
    // closeFormBtn.addEventListener('click', function() {
    //     registrationPopup.style.display = 'none';
    // });
    
    // Close registration form when cancel button is clicked
    // cancelBtn.addEventListener('click', function() {
    //     registrationPopup.style.display = 'none';
    // });
    
    // Form submission handler
    // registrationForm.addEventListener('submit', function(e) {
    //     e.preventDefault(); // Prevent actual form submission
        
        // Hide the registration popup
        // registrationPopup.style.display = 'none';
        
        // // Show the success message
        // successMessage.style.display = 'block';
        // successMessage.classList.add('active');
        
        // Scroll to top to make sure message is visible
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Reset the form for future use
        // registrationForm.reset();
        
        // Reduced timeout from 5 seconds to 1.5 seconds
        // setTimeout(function() {
    //         successMessage.classList.remove('active');
    //         setTimeout(function() {
    //             successMessage.style.display = 'none';
    //         }, 300); // Reduced fade out animation time from 500ms to 300ms
    //     }, 1500); // Changed from 5000 to 1500 milliseconds
    // });
    
    // Close success message when close button is clicked
    // closeSuccessBtn.addEventListener('click', function() {
    //     successMessage.classList.remove('active');
    //     setTimeout(function() {
    //         successMessage.style.display = 'none';
    //     }, 300); // Reduced fade out animation time here as well
    // });
    
    // Close popup when clicking outside
    // window.addEventListener('click', function(e) {
    //     if (e.target === registrationPopup) {
    //         registrationPopup.style.display = 'none';
    //     }
    // });
    
    // Menu toggle for mobile
    const menuBtn = document.getElementById('menu-btn');
    const navbar = document.querySelector('.navbar');
    
    menuBtn.addEventListener('click', function() {
        navbar.classList.toggle('active');
        menuBtn.classList.toggle('fa-times');
    });
});

function showRegisterform()
{
    document.getElementById('content').style.display = 'none';
    document.getElementById('registration-popup').style.display = 'block'; 
}
function closeform()
{
    document.getElementById('content').style.display = 'block';
    document.getElementById('registration-popup').style.display = 'none'; 
}
// let isMessageVisible = false;

// function showSuccessMessage() {
//     if (isMessageVisible) return;
    
//     const successMessage = document.getElementById('success-message');
//     isMessageVisible = true;
//     successMessage.classList.add('active');
// }

// Form submission handler
// document.getElementById('event-registration-form').addEventListener('submit', function(e) {
//     e.preventDefault();
//     showSuccessMessage();
//     // Close the registration form popup
//     document.getElementById('registration-popup').classList.remove('show');
// });

// Dismiss button handler
// document.querySelector('.close-success').addEventListener('click', function() {
//     const successMessage = document.getElementById('success-message');
//     successMessage.classList.remove('active');
//     isMessageVisible = false;
// });

function showSection(sectionName) {
    // Hide all sections first
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => section.style.display = 'none');
    
    // Hide the banner
    document.querySelector('.banner').style.display = 'none';
    
    // Show the requested section
    const selectedSection = document.getElementById(sectionName + '-section');
    if (selectedSection) {
        selectedSection.style.display = 'block';
    }
}

// Add click handler for logo to return to home
document.querySelector('.logo').addEventListener('click', function(e) {
    e.preventDefault();
    // Show banner
    document.querySelector('.banner').style.display = 'flex';
    // Hide schedule page
    document.getElementById('schedulePage').style.display = 'none';
});

function showSchedule() {
    // Hide main page elements
    document.querySelector('.header').style.display = 'none';
    document.getElementById('homePage').style.display = 'none';
    document.getElementById('registration-popup').style.display = 'none';
    
    // Show schedule page
    document.getElementById('schedulePage').style.display = 'block';
    
    // Load schedule data
    loadScheduleData();
}

function loadScheduleData() {
    // Get the schedule table body
    const tableBody = document.getElementById('scheduleTableBody');
    
    // Get data from localStorage (assuming your user page stores data there)
    const eventData = JSON.parse(localStorage.getItem('eventScheduleData')) || [];
    
    // Clear existing table content
    tableBody.innerHTML = '';
    
    // Add data to table
    eventData.forEach(item => {
        tableBody.innerHTML += `
            <tr>
                <td>${item.time}</td>
                <td>${item.eventName}</td>
                <td>${item.description}</td>
                <td>${item.venue}</td>
            </tr>
        `;
    });
}

function showRules() {
    // Hide main page elements
    document.querySelector('.header').style.display = 'none';
    document.getElementById('homePage').style.display = 'none';
    document.getElementById('registration-popup').style.display = 'none';
    document.getElementById('schedulePage').style.display = 'none';
    // Show rules
    document.getElementById('rulesPage').style.display = 'block';
}
function showHomesection() {
    document.querySelector('.header').style.display = 'flex';
    document.getElementById('homePage').style.display = 'flex';
    document.getElementById('certificatePage').style.display = 'none';
    document.getElementById('schedulePage').style.display = 'none';
    document.getElementById('rulesPage').style.display = 'none';
    document.getElementById('feedbackPage').style.display = 'none';

}
function showHome() {
    // Show header and home page
    document.querySelector('.header').style.display = 'flex';
    document.getElementById('homePage').style.display = 'flex';
    
    // Hide all other pages
    document.getElementById('schedulePage').style.display = 'none';
    document.getElementById('rulesPage').style.display = 'none';
    document.getElementById('feedbackPage').style.display = 'none';
    // document.getElementById('attendancePage').style.display = 'none';
    document.getElementById('certificatePage').style.display = 'none';
    document.getElementById('certificateDisplayPage').style.display = 'none';
    
    // Reset all forms
    if(document.getElementById('feedbackForm')) {
        document.getElementById('feedbackForm').reset();
    }
    // if(document.getElementById('attendanceVerifyForm')) {
    //     document.getElementById('attendanceVerifyForm').reset();
    // }
    // if(document.getElementById('certificateVerifyForm')) {
    //     document.getElementById('certificateVerifyForm').reset();
    // }
    
    // Ensure banner is visible
    document.querySelector('.banner').style.display = 'flex';
    
    // Remove any success messages
    const successMessage = document.querySelector('.feedback-success');
    if(successMessage) {
        successMessage.remove();
    }
    
}

// Add this to handle any menu button functionality
document.getElementById('menu-btn').addEventListener('click', function() {
    document.querySelector('.navbar').classList.toggle('active');
});
function DisplayCertificate() {
    document.querySelector('.header').style.display = 'none';
    document.getElementById('homePage').style.display = 'none';
    document.getElementById('certificatePage').style.display = 'block';
}
// function showAttendance() {
//     document.querySelector('.header').style.display = 'none';
//     document.getElementById('homePage').style.display = 'none';
//     document.getElementById('attendancePage').style.display = 'block';
    
//     // Reset the form and hide attendance sheet
//     if(document.getElementById('attendanceVerifyForm')) {
//         document.getElementById('attendanceVerifyForm').reset();
//     }
//     document.getElementById('attendanceSheet').style.display = 'none';
// }

// function verifyAndShowAttendance(event) {
//     event.preventDefault();
    
//     const eventCode = document.getElementById('attendanceEventCode').value;
//     const participantName = document.getElementById('attendanceParticipantName').value;
    
//     // Get attendance data from localStorage (assuming that's where your user page stores it)
//     const attendanceData = JSON.parse(localStorage.getItem('participantAttendance')) || [];
    
//     // Check if participant exists in the attendance data
//     const participantAttendance = attendanceData.filter(record => 
//         record.eventCode === eventCode && 
//         record.participantName === participantName
//     );
    
//     if (participantAttendance.length > 0) {
//         // Show success message
//         showVerificationSuccess();
        
//         // Display attendance records
//         displayAttendanceRecords(participantAttendance);
//     } else {
//         alert('No attendance records found for this participant.');
//     }
// }

// function displayAttendanceRecords(records) {
//     const attendanceSheet = document.getElementById('attendanceSheet');
//     attendanceSheet.innerHTML = `
//         <div class="attendance-content">
//             <div class="attendance-border">
//                 <div class="participant-details">
//                     <h2>Attendance Records</h2>
//                     <div class="participant-info">
//                         <p><strong>Participant:</strong> ${records[0].participantName}</p>
//                         <p><strong>Event Code:</strong> ${records[0].eventCode}</p>
//                     </div>
//                     <div class="attendance-records">
//                         ${records.map(record => `
//                             <div class="attendance-record">
//                                 <div class="record-date">${record.date}</div>
//                                 <div class="record-time">${record.time}</div>
//                                 <div class="record-status ${record.status.toLowerCase()}">${record.status}</div>
//                             </div>
//                         `).join('')}
//                     </div>
//                 </div>
//             </div>
//         </div>
//     `;
    
//     attendanceSheet.style.display = 'block';
// }

// function verifyDetails(eventCode, participantName) {
//     // Add your verification logic here
//     // For example, check against stored data in localStorage
//     // This is a simple example - replace with your actual verification logic
//     return eventCode.length === 6 && participantName.length > 0;
// }

// function updateDateTime() {
//     const now = new Date();
//     document.getElementById('currentDate').textContent = now.toLocaleDateString();
//     document.getElementById('currentTime').textContent = now.toLocaleTimeString();
// }

// function markAttendance() {
//     const markBtn = document.querySelector('.mark-btn');
//     markBtn.disabled = true;
//     markBtn.innerHTML = '<i class="fas fa-check"></i> Attendance Marked';
//     markBtn.style.background = '#28a745';
    
//     // Save attendance record
//     saveAttendanceRecord();
// }

// function saveAttendanceRecord() {
//     const attendanceData = {
//         eventCode: document.getElementById('eventCode').value,
//         participantName: document.getElementById('participantName').value,
//         date: new Date().toLocaleDateString(),
//         time: new Date().toLocaleTimeString(),
//         status: 'Present'
//     };
    
//     // Save to localStorage
//     let attendanceRecords = JSON.parse(localStorage.getItem('attendanceRecords')) || [];
//     attendanceRecords.push(attendanceData);
//     localStorage.setItem('attendanceRecords', JSON.stringify(attendanceRecords));
// }

function showCertificate() {
    document.querySelector('.header').style.display = 'none';
    document.getElementById('homePage').style.display = 'none';
    document.getElementById('certificatePage').style.display = 'block';
}

//     // Hide main page elements
//     document.querySelector('.header').style.display = 'none';
//     document.getElementById('homePage').style.display = 'none';
//     document.getElementById('registration-popup').style.display = 'none';
    
//     // Show certificate page
//     document.getElementById('certificatePage').style.display = 'block';
    
//     // Reset form and hide certificate preview
//     document.getElementById('certificateVerifyForm').reset();
//     document.getElementById('certificatePreview').style.display = 'none';
// }

// function verifyAndShowCertificate(event) {
//     event.preventDefault();
    
//     const eventCode = document.getElementById('certEventCode').value;
//     const participantName = document.getElementById('certParticipantName').value;
    
//     // Get certificate data from localStorage (where your user page stores it)
//     const certificateData = JSON.parse(localStorage.getItem('participantCertificates')) || [];
    
//     // Check if participant exists in the certificate data
//     const participantCertificate = certificateData.find(record => 
//         record.eventCode === eventCode && 
//         record.participantName === participantName
//     );
    
//     if (participantCertificate) {
//         // Show success message
//         showVerificationSuccess();
        
//         // After 2 seconds, show certificate with data
//         setTimeout(() => {
//             displayCertificate(participantCertificate);
//         }, 2000);
//     } else {
//         alert('No certificate found for this participant.');
//     }
// }

// function displayCertificate(certData) {
//     // Update certificate details with data from user page
//     document.getElementById('certName').textContent = certData.participantName;
//     document.getElementById('certEventName').textContent = certData.eventName;
//     document.getElementById('certDate').textContent = certData.date;
    
//     // Hide certificate form page and show certificate display page
//     document.getElementById('certificatePage').style.display = 'none';
//     document.getElementById('certificateDisplayPage').style.display = 'block';
// }

// Example of how the certificate data might be stored in your user page:
/*
const certificateData = [
    {
        eventCode: "123456",
        participantName: "John Doe",
        eventName: "Technical Workshop 2024",
        date: "March 20, 2024",
        department: "Computer Science",
        college: "ABC College",
        // ... any other certificate details
    }
];
localStorage.setItem('participantCertificates', JSON.stringify(certificateData));
*/

// function showVerificationSuccess() {
//     // Create success message element
//     const successDiv = document.createElement('div');
//     successDiv.className = 'verification-success';
//     successDiv.innerHTML = `
//         <div class="success-content">
//             <i class="fas fa-check-circle"></i>
//             <h3>Verification Successful!</h3>
//             <p>Generating your certificate...</p>
//         </div>
//     `;
    
//     // Add to body
//     document.body.appendChild(successDiv);
    
//     // Remove after 2 seconds
//     setTimeout(() => {
//         successDiv.remove();
//     }, 2000);
// }

// function verifyCertificateDetails(eventCode, participantName) {
//     // Add your verification logic here
//     // For example, check if event code is 6 digits and name is not empty
//     return eventCode.length === 6 && participantName.length > 0;
// }

// function getEventName(eventCode) {
//     // Add your logic to get event name based on event code
//     return 'Technical Event 2024';
// }

// function backToCertificateForm() {
//     document.getElementById('certificateDisplayPage').style.display = 'none';
//     document.getElementById('certificatePage').style.display = 'block';
// }

// function downloadCertificate() {
//     // Add your certificate download logic here
//     alert('Certificate download started...');
//     // Implement actual PDF generation and download here
// }

function showFeedback() {
    document.querySelector('.header').style.display = 'none';
    document.getElementById('homePage').style.display = 'none';
    document.getElementById('feedbackPage').style.display = 'block';
}

function submitFeedback(event) {
    event.preventDefault();
    
    // Get form data
    const feedbackData = {
        name: document.getElementById('feedbackName').value,
        event: document.getElementById('eventSelect').value,
        rating: document.querySelector('input[name="rating"]:checked').value,
        feedback: document.getElementById('feedbackContent').value,
        recommend: document.querySelector('input[name="recommend"]:checked').value,
        date: new Date().toISOString()
    };
    
    // Save feedback to localStorage
    let feedbacks = JSON.parse(localStorage.getItem('eventFeedbacks')) || [];
    feedbacks.push(feedbackData);
    localStorage.setItem('eventFeedbacks', JSON.stringify(feedbacks));
    
    // Show success message
    showFeedbackSuccess();
    
    // Reset form
    document.getElementById('feedbackForm').reset();
}

// function showFeedbackSuccess() {
//     // Remove any existing success message
//     const existingSuccess = document.querySelector('.feedback-success');
//     if (existingSuccess) {
//         existingSuccess.remove();
//     }
    
//     // Create success message
//     const successDiv = document.createElement('div');
//     successDiv.className = 'feedback-success';
//     successDiv.innerHTML = `
//         <div class="success-content">
//             <i class="fas fa-check-circle"></i>
//             <h3>Feedback Submitted Successfully!</h3>
//             <p>Thank you for your valuable feedback</p>
//         </div>
//     `;
    
//     // Add to body
//     document.body.appendChild(successDiv);
    
//     // Return to main page after 2 seconds
//     setTimeout(() => {
//         // Show header and home page
//         document.querySelector('.header').style.display = 'flex';
//         document.getElementById('homePage').style.display = 'flex';
        
//         // Hide feedback page
//         document.getElementById('feedbackPage').style.display = 'none';
        
//         // Ensure banner is visible
//         document.querySelector('.banner').style.display = 'flex';
        
//         // Remove success message
//         successDiv.remove();
//     }, 2000);
// }
if( window.history.replaceState )
    {
        window.history.replaceState( null, null, window.location.href );
    }

    document.querySelector('.btn').addEventListener('click', function() {
        // Add your logout logic here
        alert('Logging out...');
    });


// let certificatesection = document.querySelector(".formcontainer form");
// certificatesection.style.display = "none";