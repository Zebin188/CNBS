<?php
declare(strict_types=1);

/*
 * CNBS - Community Notices
 * Frontend page with AJAX search and filtering.
 * Data is retrieved from api/notices.php.
 */

$allowedCategories = [
    'General',
    'Maintenance',
    'Community Event',
    'Security',
    'Lost & Found'
];

$selectedCategory = trim((string) ($_GET['category'] ?? ''));

if (!in_array($selectedCategory, $allowedCategories, true)) {
    $selectedCategory = '';
}

function notice_escape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="View community announcements, maintenance updates, events and security notices.">

    <title>All Notices | CNBS</title>

    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e5e6e8;
            color: #303030;
        }

        .navbar {
            background: #292929;
            padding: 18px 6%;
        }

        .nav-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            color: #d6b77c;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 23px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #d6b77c;
        }

        .page-header {
            background: linear-gradient(120deg, #292929, #454545);
            color: white;
            padding: 65px 20px;
            text-align: center;
        }

        .page-header h1 {
            font-size: 36px;
            margin: 0 0 15px;
        }

        .page-header p {
            color: #ddd;
            font-size: 15px;
            max-width: 650px;
            margin: auto;
            line-height: 1.7;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 22px;
        }

        .notices-area {
            padding: 45px 0 65px;
        }

        .filter-panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
        }

        .filter-panel h2 {
            margin: 0 0 18px;
            font-size: 19px;
            color: #292929;
        }

        .filter-controls {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .filter-controls input,
        .filter-controls select {
            flex: 1;
            min-width: 180px;
            padding: 13px;
            border: 1px solid #d0d0d0;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        .filter-controls input:focus,
        .filter-controls select:focus {
            outline: none;
            border-color: #c5a46d;
        }

        .results-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
        }

        .results-heading h2 {
            color: #292929;
            margin: 0;
            font-size: 23px;
        }

        .results-heading span {
            color: #777;
            font-size: 14px;
        }

        .notices-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .notice-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(0,0,0,0.06);
            transition: transform 0.3s;
        }

        .notice-card:hover {
            transform: translateY(-5px);
        }

        .notice-banner {
            background: #292929;
            padding: 17px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .notice-category {
            color: #d6b77c;
            font-size: 13px;
            font-weight: bold;
        }

        .priority {
            font-size: 11px;
            font-weight: bold;
            padding: 6px 9px;
            border-radius: 20px;
            background: #eee8dc;
            color: #80663e;
        }

        .priority.urgent {
            background: #fce2df;
            color: #a13d34;
        }

        .priority.important {
            background: #fff0d5;
            color: #946b25;
        }

        .notice-body {
            padding: 22px;
        }

        .notice-date {
            color: #888;
            font-size: 12px;
        }

        .notice-body h3 {
            color: #292929;
            font-size: 18px;
            line-height: 1.4;
            margin: 14px 0;
        }

        .notice-body p {
            color: #666;
            font-size: 14px;
            line-height: 1.7;
            min-height: 95px;
        }

        .read-more {
            display: inline-block;
            margin-top: 10px;
            color: #967744;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
        }

        .read-more:hover {
            text-decoration: underline;
        }

        .no-results,
        .loading-message,
        .error-message {
            text-align: center;
            background: white;
            padding: 35px;
            border-radius: 10px;
            color: #777;
            grid-column: 1 / -1;
        }

        .error-message {
            color: #a13d34;
        }

        .no-results[hidden],
        .loading-message[hidden],
        .error-message[hidden] {
            display: none;
        }

        .footer {
            background: #292929;
            color: #ccc;
            text-align: center;
            padding: 23px;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .notices-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .nav-inner {
                flex-direction: column;
            }

            .nav-links {
                justify-content: center;
            }

            .page-header h1 {
                font-size: 28px;
            }

            .notices-grid {
                grid-template-columns: 1fr;
            }

            .results-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="nav-inner">
        <a href="index.php" class="brand">CNBS</a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="index.php#categories">Categories</a>
            <a href="notices.php">Notices</a>
            <a href="login.php">Login</a>
        </nav>
    </div>
</header>

<section class="page-header">
    <h1>Community Notices</h1>
    <p>
        Stay updated with the latest announcements, community events,
        maintenance schedules and important security alerts.
    </p>
</section>

<main class="notices-area">
    <div class="container">

        <section class="filter-panel">
            <h2>Find a Notice</h2>

            <div class="filter-controls">

                <input
                    type="search"
                    id="searchInput"
                    placeholder="Search notices..."
                    aria-label="Search notices"
                >

                <select id="categoryFilter" aria-label="Filter by category">
                    <option value="">All Categories</option>

                    <?php foreach ($allowedCategories as $category): ?>
                        <option
                            value="<?php echo notice_escape($category); ?>"
                            <?php echo $selectedCategory === $category ? 'selected' : ''; ?>
                        >
                            <?php echo notice_escape($category); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="priorityFilter" aria-label="Filter by priority">
                    <option value="">All Priorities</option>
                    <option value="Urgent">Urgent</option>
                    <option value="Important">Important</option>
                    <option value="Normal">Normal</option>
                </select>

            </div>
        </section>

        <div class="results-heading">
            <h2>All Announcements</h2>
            <span id="resultCount" aria-live="polite">Loading notices...</span>
        </div>

        <div
            class="notices-grid"
            id="noticesGrid"
            aria-live="polite"
        ></div>

        <div class="loading-message" id="loadingMessage" hidden>
            Loading notices...
        </div>

        <div class="no-results" id="noResults" hidden>
            <h3>No Notices Found</h3>
            <p>Try changing your search or filter selection.</p>
        </div>

        <div class="error-message" id="errorMessage" hidden>
            <h3>Unable to Load Notices</h3>
            <p id="errorText">
                Please try again later.
            </p>
        </div>

    </div>
</main>

<footer class="footer">
    &copy; <?php echo date('Y'); ?>
    Community Notice Board System (CNBS). All rights reserved.
</footer>

<script>
"use strict";

const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");
const priorityFilter = document.getElementById("priorityFilter");

const noticesGrid = document.getElementById("noticesGrid");
const resultCount = document.getElementById("resultCount");

const loadingMessage = document.getElementById("loadingMessage");
const noResults = document.getElementById("noResults");
const errorMessage = document.getElementById("errorMessage");
const errorText = document.getElementById("errorText");

let requestController = null;
let debounceTimer = null;

function createElement(tag, className, text) {
    const element = document.createElement(tag);

    if (className) {
        element.className = className;
    }

    if (text !== undefined && text !== null) {
        element.textContent = String(text);
    }

    return element;
}

function displayNotices(notices) {
    noticesGrid.replaceChildren();

    notices.forEach(notice => {
        const noticeId = Number(notice.notice_id ?? notice.id);

        if (!Number.isInteger(noticeId) || noticeId <= 0) {
            return;
        }

        const category = notice.category_name ?? notice.category ?? "General";
        const priority = notice.priority ?? "Normal";
        const title = notice.title ?? "Untitled Notice";
        const content = notice.content ?? notice.summary ?? "";
        const author = notice.author_name ?? notice.author ?? "Community Management";
        const date = notice.created_at ?? notice.date ?? "";

        const card = createElement("article", "notice-card");

        const banner = createElement("div", "notice-banner");

        banner.appendChild(
            createElement("span", "notice-category", category)
        );

        const priorityClass = String(priority).toLowerCase();
        const priorityBadge = createElement(
            "span",
            "priority " + (
                priorityClass === "urgent" || priorityClass === "important"
                    ? priorityClass
                    : ""
            ),
            priority
        );

        banner.appendChild(priorityBadge);

        const body = createElement("div", "notice-body");

        const dateLabel = createElement(
            "span",
            "notice-date",
            date ? date + " ΓÇó By " + author : "By " + author
        );

        const heading = createElement("h3", "", title);

        const description = createElement(
            "p",
            "",
            String(content).length > 180
                ? String(content).substring(0, 180) + "..."
                : content
        );

        const readMore = createElement(
            "a",
            "read-more",
            "Read Full Notice ΓåÆ"
        );

        readMore.href = "notice-details.php?id=" + encodeURIComponent(noticeId);

        body.append(dateLabel, heading, description, readMore);
        card.append(banner, body);

        noticesGrid.appendChild(card);
    });

    const displayedCount = noticesGrid.children.length;

    resultCount.textContent = displayedCount + " notices found";
    noResults.hidden = displayedCount !== 0;
}

async function filterNotices() {
    if (requestController) {
        requestController.abort();
    }

    requestController = new AbortController();

    const params = new URLSearchParams({
        search: searchInput.value.trim(),
        category: categoryFilter.value,
        priority: priorityFilter.value
    });

    loadingMessage.hidden = false;
    noResults.hidden = true;
    errorMessage.hidden = true;
    resultCount.textContent = "Searching...";

    try {
        const response = await fetch(
            "api/notices.php?" + params.toString(),
            {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                },
                signal: requestController.signal
            }
        );

        if (!response.ok) {
            throw new Error("Server returned HTTP " + response.status);
        }

        const result = await response.json();

        if (
            !result ||
            result.status !== "success" ||
            !Array.isArray(result.data)
        ) {
            throw new Error(
                result?.message || "Unexpected API response."
            );
        }

        displayNotices(result.data);

    } catch (error) {
        if (error.name === "AbortError") {
            return;
        }

        console.error("Notice loading error:", error);

        noticesGrid.replaceChildren();
        resultCount.textContent = "Unable to load notices";

        errorText.textContent =
            "The notice service could not be reached. Please try again.";

        errorMessage.hidden = false;
        noResults.hidden = true;

    } finally {
        loadingMessage.hidden = true;
    }
}

function scheduleSearch() {
    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(filterNotices, 350);
}

searchInput.addEventListener("input", scheduleSearch);
categoryFilter.addEventListener("change", filterNotices);
priorityFilter.addEventListener("change", filterNotices);

// Load the initial notice list.
filterNotices();
</script>

</body>
</html>
