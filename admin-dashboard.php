<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CNBS</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #faf7f2;
            color: #292929;
        }
        .dashboard {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            flex-shrink: 0;
            background-color: #292929;
            color: white;
            padding: 25px 20px;
        }
        .sidebar h2 {
            color: #d6b77c;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .sidebar p {
            color: #cccccc;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 6px;
        }
        .sidebar a:hover {
            background-color: #d6b77c;
            color: #292929;
        }
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }
        .welcome {
            background-color: #292929;
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .welcome h1 {
            color: #d6b77c;
            margin-bottom: 10px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background-color: white;
            border: 1px solid #e6ddd0;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card h3 {
            font-size: 15px;
            margin-bottom: 12px;
        }
        .stat-card p {
            font-size: 30px;
            font-weight: bold;
            color: #b67c3b;
        }
        .section {
            background-color: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            border: 1px solid #e6ddd0;
        }
        .section h2 {
            margin-bottom: 20px;
        }
        .section > p {
            margin-bottom: 15px;
            color: #5c5349;
        }
        .table-container {
            overflow-x: auto;
        }
        .section table {
            width: 100%;
            border-collapse: collapse;
        }
        .section th, .section td {
            padding: 12px;
            border: 1px solid #e6ddd0;
            text-align: left;
            font-size: 14px;
        }
        .section th {
            background-color: #d6b77c;
            color: #292929;
        }
        .section tr:nth-child(even) {
            background-color: #faf7f2;
        }
        .action-btn {
            background-color: #b67c3b;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin: 3px;
        }
        .action-btn:hover {
            background-color: #967744;
        }
        .danger-btn {
            background-color: #b84242;
        }
        .danger-btn:hover {
            background-color: #923333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            font-family: inherit;
        }
        .footer-text {
            text-align: center;
            color: #777777;
            font-size: 12px;
            padding: 20px;
        }
        @media (max-width: 800px) {
            .dashboard {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .main-content {
                padding: 15px;
            }
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 500px) {
            .stats {
                grid-template-columns: 1fr;
            }
            .section {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <h2>CNBS.</h2>
        <p>System Administrator</p>
        <nav>
            <a href="#overview">Dashboard Overview</a>
            <a href="#notices">Manage Notices</a>
            <a href="#users">Manage Users</a>
            <a href="#categories">Manage Categories</a>
            <a href="#comments">Moderate Comments</a>
            <a href="#logs">Audit Logs</a>
            <a href="#settings">System Settings</a>
        </nav>
        <hr>
        <a href="index.php">Back to Homepage</a>
        <a href="notices.php">Public Notices</a>
    </aside>
    <main class="main-content">
        <div class="welcome">
            <h1>Welcome Back, Admin!</h1>
            <p>Manage community notices, users, categories and system activities.</p>
        </div>
        <section class="section" id="overview">
            <h2>Dashboard Overview</h2>
            <div class="stats">
                <div class="stat-card">
                    <h3>Total Notices</h3>
                    <p id="totalNotices">3</p>
                </div>
                <div class="stat-card">
                    <h3>Pending Notices</h3>
                    <p id="pendingNotices">1</p>
                </div>
                <div class="stat-card">
                    <h3>Published Notices</h3>
                    <p id="publishedNotices">2</p>
                </div>
                <div class="stat-card">
                    <h3>Registered Users</h3>
                    <p>3</p>
                </div>
                <div class="stat-card">
                    <h3>Categories</h3>
                    <p id="totalCategories">3</p>
                </div>
                <div class="stat-card">
                    <h3>Comments</h3>
                    <p>2</p>
                </div>
            </div>
        </section>
        <section class="section" id="notices">
            <h2>Manage Notices</h2>
            <p>Review community announcements.</p>
            <div class="table-container">
                <table id="noticeTable">
                    <tr>
                        <th>ID</th>
                        <th>Notice Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Final Exam Timetable Released</td>
                        <td>Academic</td>
                        <td class="notice-status">Published</td>
                        <td>Reviewed</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Annual Tech Talk 2026</td>
                        <td>Events</td>
                        <td class="notice-status">Pending</td>
                        <td>
                            <button type="button" class="action-btn" onclick="approveNotice(this)">Approve</button>
                            <button type="button" class="action-btn danger-btn" onclick="rejectNotice(this)">Reject</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Wi-Fi Maintenance Notice</td>
                        <td>Maintenance</td>
                        <td class="notice-status">Published</td>
                        <td>Reviewed</td>
                    </tr>
                </table>
            </div>
        </section>
        <section class="section" id="users">
            <h2>Manage Users</h2>
            <p>View and manage registered users.</p>
            <div class="table-container">
                <table>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>admin</td>
                        <td>Admin</td>
                        <td>Active</td>
                        <td>Protected</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>ali_student</td>
                        <td>Resident</td>
                        <td class="user-status">Active</td>
                        <td>
                            <button type="button" class="action-btn danger-btn" onclick="changeUserStatus(this)">Deactivate</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>siti_lecturer</td>
                        <td>Community Manager</td>
                        <td class="user-status">Active</td>
                        <td>
                            <button type="button" class="action-btn danger-btn" onclick="changeUserStatus(this)">Deactivate</button>
                        </td>
                    </tr>
                </table>
            </div>
        </section>
        <section class="section" id="categories">
            <h2>Manage Categories</h2>
            <form id="categoryForm">
                <div class="form-group">
                    <label for="categoryName">Category Name</label>
                    <input type="text" id="categoryName" maxlength="100" required>
                </div>
                <div class="form-group">
                    <label for="categoryDescription">Description</label>
                    <textarea id="categoryDescription" rows="3"></textarea>
                </div>
                <button type="submit" class="action-btn">Add Category</button>
            </form>
            <div class="table-container">
                <table id="categoryTable">
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Description</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Academic</td>
                        <td>Exam and class updates</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Events</td>
                        <td>Community events</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Maintenance</td>
                        <td>Facility maintenance</td>
                    </tr>
                </table>
            </div>
        </section>
        <section class="section" id="comments">
            <h2>Moderate Comments</h2>
            <div class="table-container">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>ali_student</td>
                        <td>Thank you for the update!</td>
                        <td class="comment-status">Approved</td>
                        <td>
                            <button type="button" class="action-btn danger-btn" onclick="changeCommentStatus(this)">Hide</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>ali_student</td>
                        <td>Do we need to register before attending?</td>
                        <td class="comment-status">Approved</td>
                        <td>
                            <button type="button" class="action-btn danger-btn" onclick="changeCommentStatus(this)">Hide</button>
                        </td>
                    </tr>
                </table>
            </div>
        </section>
        <section class="section" id="logs">
            <h2>Audit Logs</h2>
            <p>Recent system activities.</p>
            <div class="table-container">
                <table>
                    <tr>
                        <th>Log ID</th>
                        <th>Username</th>
                        <th>Action</th>
                        <th>Details</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>admin</td>
                        <td>ADD_NOTICE</td>
                        <td>Created Final Exam Timetable notice</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>siti_lecturer</td>
                        <td>ADD_NOTICE</td>
                        <td>Created Annual Tech Talk notice</td>
                    </tr>
                </table>
            </div>
        </section>
        <section class="section" id="settings">
            <h2>System Settings</h2>
            <form id="settingsForm">
                <div class="form-group">
                    <label for="siteName">Website Name</label>
                    <input type="text" id="siteName" value="Campus Notice Board" required>
                </div>
                <div class="form-group">
                    <label for="fileSize">Maximum File Size</label>
                    <select id="fileSize">
                        <option value="2MB">2MB</option>
                        <option value="5MB" selected>5MB</option>
                        <option value="10MB">10MB</option>
                    </select>
                </div>
                <button type="submit" class="action-btn">Save Settings</button>
            </form>
        </section>
        <footer class="footer-text">
            &copy; 2026 Community Notice Board System. All rights reserved.
        </footer>
    </main>
</div>
<script>
    function updateStats() {
        const statuses = document.querySelectorAll(".notice-status");
        let pending = 0;
        let published = 0;
        statuses.forEach(function(status) {
            if (status.textContent.trim() === "Pending") {
                pending++;
            }
            if (status.textContent.trim() === "Published") {
                published++;
            }
        });
        document.getElementById("totalNotices").textContent = statuses.length;
        document.getElementById("pendingNotices").textContent = pending;
        document.getElementById("publishedNotices").textContent = published;
    }
    function approveNotice(button) {
        const row = button.closest("tr");
        row.querySelector(".notice-status").textContent = "Published";
        button.parentElement.textContent = "Reviewed";
        updateStats();
        alert("Demo: Notice approved on screen.");
    }
    function rejectNotice(button) {
        const row = button.closest("tr");
        row.querySelector(".notice-status").textContent = "Rejected";
        button.parentElement.textContent = "Reviewed";
        updateStats();
        alert("Demo: Notice rejected on screen.");
    }
    function changeUserStatus(button) {
        const row = button.closest("tr");
        const status = row.querySelector(".user-status");
        if (status.textContent.trim() === "Active") {
            status.textContent = "Inactive";
            button.textContent = "Activate";
        } else {
            status.textContent = "Active";
            button.textContent = "Deactivate";
        }
        alert("Demo: User status changed on screen.");
    }
    document.getElementById("categoryForm").addEventListener("submit", function(event) {
        event.preventDefault();
        const name = document.getElementById("categoryName").value.trim();
        const description = document.getElementById("categoryDescription").value.trim();
        if (name === "") {
            alert("Please enter a category name.");
            return;
        }
        const table = document.getElementById("categoryTable");
        const row = table.insertRow();
        const id = table.rows.length - 1;
        row.insertCell(0).textContent = id;
        row.insertCell(1).textContent = name;
        row.insertCell(2).textContent = description;
        document.getElementById("totalCategories").textContent = table.rows.length - 1;
        this.reset();
        alert("Demo: Category added on screen.");
    });
    function changeCommentStatus(button) {
        const row = button.closest("tr");
        const status = row.querySelector(".comment-status");
        if (status.textContent.trim() === "Approved") {
            status.textContent = "Hidden";
            button.textContent = "Approve";
        } else {
            status.textContent = "Approved";
            button.textContent = "Hide";
        }
        alert("Demo: Comment status changed on screen.");
    }
    document.getElementById("settingsForm").addEventListener("submit", function(event) {
        event.preventDefault();
        alert("Demo: Settings updated on screen only.");
    });
    updateStats();
</script>
</body>
</html>
