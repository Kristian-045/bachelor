<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>ReserveMe API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.9.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.9.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authentication" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authentication">
                    <a href="#authentication">Authentication</a>
                </li>
                                    <ul id="tocify-subheader-authentication" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-auth-login">
                                <a href="#authentication-POSTapi-v1-auth-login">Login</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-auth-logout">
                                <a href="#authentication-POSTapi-v1-auth-logout">Logout</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-auth-forgot-password">
                                <a href="#authentication-POSTapi-v1-auth-forgot-password">Forgot Password</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-auth-reset-password">
                                <a href="#authentication-POSTapi-v1-auth-reset-password">Reset Password</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-auth-email-verification-notification">
                                <a href="#authentication-POSTapi-v1-auth-email-verification-notification">Resend Verification Email</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentication-GETapi-v1-auth-email-verify--id---hash-">
                                <a href="#authentication-GETapi-v1-auth-email-verify--id---hash-">Verify Email</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentication-GETapi-v1-user">
                                <a href="#authentication-GETapi-v1-user">User Details</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-capacity-reservations" class="tocify-header">
                <li class="tocify-item level-1" data-unique="capacity-reservations">
                    <a href="#capacity-reservations">Capacity Reservations</a>
                </li>
                                    <ul id="tocify-subheader-capacity-reservations" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="capacity-reservations-POSTapi-v1-capacity-reservations--reservation_id--attend">
                                <a href="#capacity-reservations-POSTapi-v1-capacity-reservations--reservation_id--attend">Attend Reservation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="capacity-reservations-DELETEapi-v1-capacity-reservations-attendees--attendee_id-">
                                <a href="#capacity-reservations-DELETEapi-v1-capacity-reservations-attendees--attendee_id-">Cancel Attendance</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-group-members" class="tocify-header">
                <li class="tocify-item level-1" data-unique="group-members">
                    <a href="#group-members">Group Members</a>
                </li>
                                    <ul id="tocify-subheader-group-members" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="group-members-GETapi-v1-groups--group_id--members">
                                <a href="#group-members-GETapi-v1-groups--group_id--members">List Group Members</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="group-members-POSTapi-v1-groups--group_id--members">
                                <a href="#group-members-POSTapi-v1-groups--group_id--members">Add Members to Group</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="group-members-PUTapi-v1-groups--group_id--members--member_id-">
                                <a href="#group-members-PUTapi-v1-groups--group_id--members--member_id-">Update Member Role</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="group-members-DELETEapi-v1-groups--group_id--members--member_id-">
                                <a href="#group-members-DELETEapi-v1-groups--group_id--members--member_id-">Remove Member from Group</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-group-roles" class="tocify-header">
                <li class="tocify-item level-1" data-unique="group-roles">
                    <a href="#group-roles">Group Roles</a>
                </li>
                                    <ul id="tocify-subheader-group-roles" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="group-roles-GETapi-v1-groups--group_id--roles">
                                <a href="#group-roles-GETapi-v1-groups--group_id--roles">List Roles in Group</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="group-roles-POSTapi-v1-groups--group_id--roles">
                                <a href="#group-roles-POSTapi-v1-groups--group_id--roles">Create Role</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="group-roles-PUTapi-v1-groups--group_id--roles--role_id-">
                                <a href="#group-roles-PUTapi-v1-groups--group_id--roles--role_id-">Update Role</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="group-roles-DELETEapi-v1-groups--group_id--roles--role_id-">
                                <a href="#group-roles-DELETEapi-v1-groups--group_id--roles--role_id-">Delete Role</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-groups" class="tocify-header">
                <li class="tocify-item level-1" data-unique="groups">
                    <a href="#groups">Groups</a>
                </li>
                                    <ul id="tocify-subheader-groups" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="groups-GETapi-v1-groups">
                                <a href="#groups-GETapi-v1-groups">List Groups</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="groups-GETapi-v1-groups--group_id-">
                                <a href="#groups-GETapi-v1-groups--group_id-">View Group</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="groups-POSTapi-v1-groups">
                                <a href="#groups-POSTapi-v1-groups">Create Group</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="groups-PUTapi-v1-groups--group_id-">
                                <a href="#groups-PUTapi-v1-groups--group_id-">Update Group</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="groups-DELETEapi-v1-groups--group_id-">
                                <a href="#groups-DELETEapi-v1-groups--group_id-">Delete Group</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-guest-management" class="tocify-header">
                <li class="tocify-item level-1" data-unique="guest-management">
                    <a href="#guest-management">Guest Management</a>
                </li>
                                    <ul id="tocify-subheader-guest-management" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="guest-management-GETapi-v1-guests">
                                <a href="#guest-management-GETapi-v1-guests">List Guests</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="guest-management-GETapi-v1-guests--id-">
                                <a href="#guest-management-GETapi-v1-guests--id-">View Guest</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="guest-management-PUTapi-v1-guests--id-">
                                <a href="#guest-management-PUTapi-v1-guests--id-">Update Guest</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="guest-management-DELETEapi-v1-guests--id-">
                                <a href="#guest-management-DELETEapi-v1-guests--id-">Delete Guest</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-reservation-templates" class="tocify-header">
                <li class="tocify-item level-1" data-unique="reservation-templates">
                    <a href="#reservation-templates">Reservation Templates</a>
                </li>
                                    <ul id="tocify-subheader-reservation-templates" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="reservation-templates-GETapi-v1-reservation-templates">
                                <a href="#reservation-templates-GETapi-v1-reservation-templates">List Reservation Templates</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservation-templates-POSTapi-v1-reservation-templates">
                                <a href="#reservation-templates-POSTapi-v1-reservation-templates">Create Reservation Template</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservation-templates-GETapi-v1-reservation-templates--id-">
                                <a href="#reservation-templates-GETapi-v1-reservation-templates--id-">View Reservation Template</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservation-templates-PUTapi-v1-reservation-templates--id-">
                                <a href="#reservation-templates-PUTapi-v1-reservation-templates--id-">Update Reservation Template</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservation-templates-DELETEapi-v1-reservation-templates--id-">
                                <a href="#reservation-templates-DELETEapi-v1-reservation-templates--id-">Delete Reservation Template</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-reservations" class="tocify-header">
                <li class="tocify-item level-1" data-unique="reservations">
                    <a href="#reservations">Reservations</a>
                </li>
                                    <ul id="tocify-subheader-reservations" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="reservations-GETapi-v1-reservations">
                                <a href="#reservations-GETapi-v1-reservations">List Reservations</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-GETapi-v1-reservations-calendar">
                                <a href="#reservations-GETapi-v1-reservations-calendar">Calendar Data</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-GETapi-v1-reservations--reservation_id-">
                                <a href="#reservations-GETapi-v1-reservations--reservation_id-">View Reservation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-POSTapi-v1-reservations">
                                <a href="#reservations-POSTapi-v1-reservations">Create Reservation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-POSTapi-v1-reservations-verify-guest--reservation_id-">
                                <a href="#reservations-POSTapi-v1-reservations-verify-guest--reservation_id-">Verify Guest Reservation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-GETapi-v1-my-reservations">
                                <a href="#reservations-GETapi-v1-my-reservations">List My Reservations</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-PUTapi-v1-reservations--reservation_id-">
                                <a href="#reservations-PUTapi-v1-reservations--reservation_id-">Update Reservation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-DELETEapi-v1-reservations--reservation_id-">
                                <a href="#reservations-DELETEapi-v1-reservations--reservation_id-">Delete Reservation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="reservations-GETapi-v1-search-reservers">
                                <a href="#reservations-GETapi-v1-search-reservers">Search Reservers</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-settings" class="tocify-header">
                <li class="tocify-item level-1" data-unique="settings">
                    <a href="#settings">Settings</a>
                </li>
                                    <ul id="tocify-subheader-settings" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="settings-GETapi-v1-settings">
                                <a href="#settings-GETapi-v1-settings">List Settings</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="settings-PUTapi-v1-settings">
                                <a href="#settings-PUTapi-v1-settings">Update Setting</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-sport-fields" class="tocify-header">
                <li class="tocify-item level-1" data-unique="sport-fields">
                    <a href="#sport-fields">Sport Fields</a>
                </li>
                                    <ul id="tocify-subheader-sport-fields" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="sport-fields-GETapi-v1-sport-fields">
                                <a href="#sport-fields-GETapi-v1-sport-fields">List Sport Fields</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="sport-fields-GETapi-v1-sport-fields--sport_field_id-">
                                <a href="#sport-fields-GETapi-v1-sport-fields--sport_field_id-">View Sport Field</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="sport-fields-POSTapi-v1-sport-fields">
                                <a href="#sport-fields-POSTapi-v1-sport-fields">Create Sport Field</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="sport-fields-PUTapi-v1-sport-fields--sport_field_id-">
                                <a href="#sport-fields-PUTapi-v1-sport-fields--sport_field_id-">Update Sport Field</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="sport-fields-DELETEapi-v1-sport-fields--sport_field_id-">
                                <a href="#sport-fields-DELETEapi-v1-sport-fields--sport_field_id-">Delete Sport Field</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-user-management" class="tocify-header">
                <li class="tocify-item level-1" data-unique="user-management">
                    <a href="#user-management">User Management</a>
                </li>
                                    <ul id="tocify-subheader-user-management" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="user-management-GETapi-v1-users">
                                <a href="#user-management-GETapi-v1-users">List Users</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="user-management-GETapi-v1-users--id-">
                                <a href="#user-management-GETapi-v1-users--id-">View User</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="user-management-PUTapi-v1-users--id-">
                                <a href="#user-management-PUTapi-v1-users--id-">Update User Profile</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="user-management-DELETEapi-v1-users--id-">
                                <a href="#user-management-DELETEapi-v1-users--id-">Delete User</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: April 23, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost:8000</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {YOUR_AUTH_KEY}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>You can retrieve your token by calling the <b>/api/v1/auth/login</b> endpoint.</p>

        <h1 id="authentication">Authentication</h1>

    <p>APIs for managing authentication and user sessions.</p>

                                <h2 id="authentication-POSTapi-v1-auth-login">Login</h2>

<p>
</p>

<p>Authenticate a user and return a Sanctum access token.</p>

<span id="example-requests-POSTapi-v1-auth-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"user@example.com\",
    \"password\": \"secret\",
    \"device_name\": \"iPhone 15\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "user@example.com",
    "password": "secret",
    "device_name": "iPhone 15"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-login">
</span>
<span id="execution-results-POSTapi-v1-auth-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-login" data-method="POST"
      data-path="api/v1/auth/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-login"
                    onclick="tryItOut('POSTapi-v1-auth-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-login"
                    onclick="cancelTryOut('POSTapi-v1-auth-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-login"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-auth-login"
               value="user@example.com"
               data-component="body">
    <br>
<p>The email of the user. Example: <code>user@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-auth-login"
               value="secret"
               data-component="body">
    <br>
<p>The password of the user. Example: <code>secret</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>device_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="device_name"                data-endpoint="POSTapi-v1-auth-login"
               value="iPhone 15"
               data-component="body">
    <br>
<p>optional A name for the device being used. Example: <code>iPhone 15</code></p>
        </div>
        </form>

                    <h2 id="authentication-POSTapi-v1-auth-logout">Logout</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Revoke the current user's access token.</p>

<span id="example-requests-POSTapi-v1-auth-logout">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/logout" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/logout"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-logout">
</span>
<span id="execution-results-POSTapi-v1-auth-logout" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-logout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-logout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-logout" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-logout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-logout" data-method="POST"
      data-path="api/v1/auth/logout"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-logout', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-logout"
                    onclick="tryItOut('POSTapi-v1-auth-logout');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-logout"
                    onclick="cancelTryOut('POSTapi-v1-auth-logout');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-logout"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/logout</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-auth-logout"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="authentication-POSTapi-v1-auth-forgot-password">Forgot Password</h2>

<p>
</p>

<p>Send a password reset link to the given user.</p>

<span id="example-requests-POSTapi-v1-auth-forgot-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/forgot-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"user@example.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/forgot-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "user@example.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-forgot-password">
</span>
<span id="execution-results-POSTapi-v1-auth-forgot-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-forgot-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-forgot-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-forgot-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-forgot-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-forgot-password" data-method="POST"
      data-path="api/v1/auth/forgot-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-forgot-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-forgot-password"
                    onclick="tryItOut('POSTapi-v1-auth-forgot-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-forgot-password"
                    onclick="cancelTryOut('POSTapi-v1-auth-forgot-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-forgot-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/forgot-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-auth-forgot-password"
               value="user@example.com"
               data-component="body">
    <br>
<p>The user's email address. Example: <code>user@example.com</code></p>
        </div>
        </form>

                    <h2 id="authentication-POSTapi-v1-auth-reset-password">Reset Password</h2>

<p>
</p>

<p>Reset the user's password using a reset token.</p>

<span id="example-requests-POSTapi-v1-auth-reset-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"token\": \"architecto\",
    \"email\": \"user@example.com\",
    \"password\": \"new-secret\",
    \"password_confirmation\": \"new-secret\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "token": "architecto",
    "email": "user@example.com",
    "password": "new-secret",
    "password_confirmation": "new-secret"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-reset-password">
</span>
<span id="execution-results-POSTapi-v1-auth-reset-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-reset-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-reset-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-reset-password" data-method="POST"
      data-path="api/v1/auth/reset-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-reset-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-reset-password"
                    onclick="tryItOut('POSTapi-v1-auth-reset-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-reset-password"
                    onclick="cancelTryOut('POSTapi-v1-auth-reset-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-reset-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/reset-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="architecto"
               data-component="body">
    <br>
<p>The password reset token. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="user@example.com"
               data-component="body">
    <br>
<p>The user's email address. Example: <code>user@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="new-secret"
               data-component="body">
    <br>
<p>The new password. Example: <code>new-secret</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password_confirmation</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password_confirmation"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="new-secret"
               data-component="body">
    <br>
<p>Must match the password. Example: <code>new-secret</code></p>
        </div>
        </form>

                    <h2 id="authentication-POSTapi-v1-auth-email-verification-notification">Resend Verification Email</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Resend the email verification notification if enabled in settings.</p>

<span id="example-requests-POSTapi-v1-auth-email-verification-notification">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/email/verification-notification" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/email/verification-notification"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-email-verification-notification">
</span>
<span id="execution-results-POSTapi-v1-auth-email-verification-notification" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-email-verification-notification"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-email-verification-notification"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-email-verification-notification" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-email-verification-notification">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-email-verification-notification" data-method="POST"
      data-path="api/v1/auth/email/verification-notification"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-email-verification-notification', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-email-verification-notification"
                    onclick="tryItOut('POSTapi-v1-auth-email-verification-notification');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-email-verification-notification"
                    onclick="cancelTryOut('POSTapi-v1-auth-email-verification-notification');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-email-verification-notification"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/email/verification-notification</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-auth-email-verification-notification"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-email-verification-notification"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-email-verification-notification"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="authentication-GETapi-v1-auth-email-verify--id---hash-">Verify Email</h2>

<p>
</p>

<p>Verify the user's email address.</p>

<span id="example-requests-GETapi-v1-auth-email-verify--id---hash-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/auth/email/verify/1/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/email/verify/1/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-auth-email-verify--id---hash-">
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;auth.invalid_verification_link&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-auth-email-verify--id---hash-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-auth-email-verify--id---hash-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-auth-email-verify--id---hash-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-auth-email-verify--id---hash-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-auth-email-verify--id---hash-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-auth-email-verify--id---hash-" data-method="GET"
      data-path="api/v1/auth/email/verify/{id}/{hash}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-auth-email-verify--id---hash-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-auth-email-verify--id---hash-"
                    onclick="tryItOut('GETapi-v1-auth-email-verify--id---hash-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-auth-email-verify--id---hash-"
                    onclick="cancelTryOut('GETapi-v1-auth-email-verify--id---hash-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-auth-email-verify--id---hash-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/auth/email/verify/{id}/{hash}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-auth-email-verify--id---hash-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-auth-email-verify--id---hash-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-auth-email-verify--id---hash-"
               value="1"
               data-component="url">
    <br>
<p>The user ID. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>hash</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hash"                data-endpoint="GETapi-v1-auth-email-verify--id---hash-"
               value="architecto"
               data-component="url">
    <br>
<p>The verification hash. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="authentication-GETapi-v1-user">User Details</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get the currently authenticated user's details.</p>

<span id="example-requests-GETapi-v1-user">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/user" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/user"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-user">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-user" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-user"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-user" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-user">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-user" data-method="GET"
      data-path="api/v1/user"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-user', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-user"
                    onclick="tryItOut('GETapi-v1-user');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-user"
                    onclick="cancelTryOut('GETapi-v1-user');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-user"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/user</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-user"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="capacity-reservations">Capacity Reservations</h1>

    <p>APIs for attending or canceling attendance in capacity-based reservations.</p>

                                <h2 id="capacity-reservations-POSTapi-v1-capacity-reservations--reservation_id--attend">Attend Reservation</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Register a user to attend a capacity-based reservation.</p>

<span id="example-requests-POSTapi-v1-capacity-reservations--reservation_id--attend">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/capacity-reservations/1/attend" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"user_id\": 16
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/capacity-reservations/1/attend"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "user_id": 16
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-capacity-reservations--reservation_id--attend">
</span>
<span id="execution-results-POSTapi-v1-capacity-reservations--reservation_id--attend" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-capacity-reservations--reservation_id--attend"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-capacity-reservations--reservation_id--attend"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-capacity-reservations--reservation_id--attend" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-capacity-reservations--reservation_id--attend">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-capacity-reservations--reservation_id--attend" data-method="POST"
      data-path="api/v1/capacity-reservations/{reservation_id}/attend"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-capacity-reservations--reservation_id--attend', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-capacity-reservations--reservation_id--attend"
                    onclick="tryItOut('POSTapi-v1-capacity-reservations--reservation_id--attend');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-capacity-reservations--reservation_id--attend"
                    onclick="cancelTryOut('POSTapi-v1-capacity-reservations--reservation_id--attend');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-capacity-reservations--reservation_id--attend"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/capacity-reservations/{reservation_id}/attend</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-capacity-reservations--reservation_id--attend"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-capacity-reservations--reservation_id--attend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-capacity-reservations--reservation_id--attend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>reservation_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="reservation_id"                data-endpoint="POSTapi-v1-capacity-reservations--reservation_id--attend"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-v1-capacity-reservations--reservation_id--attend"
               value="16"
               data-component="body">
    <br>
<p>optional The ID of the user to register. Defaults to the authenticated user. Example: <code>16</code></p>
        </div>
        </form>

                    <h2 id="capacity-reservations-DELETEapi-v1-capacity-reservations-attendees--attendee_id-">Cancel Attendance</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Remove a user's registration from a capacity-based reservation.</p>

<span id="example-requests-DELETEapi-v1-capacity-reservations-attendees--attendee_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/capacity-reservations/attendees/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/capacity-reservations/attendees/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-capacity-reservations-attendees--attendee_id-">
</span>
<span id="execution-results-DELETEapi-v1-capacity-reservations-attendees--attendee_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-capacity-reservations-attendees--attendee_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-capacity-reservations-attendees--attendee_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-capacity-reservations-attendees--attendee_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-capacity-reservations-attendees--attendee_id-" data-method="DELETE"
      data-path="api/v1/capacity-reservations/attendees/{attendee_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-capacity-reservations-attendees--attendee_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
                    onclick="tryItOut('DELETEapi-v1-capacity-reservations-attendees--attendee_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
                    onclick="cancelTryOut('DELETEapi-v1-capacity-reservations-attendees--attendee_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/capacity-reservations/attendees/{attendee_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>attendee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="attendee_id"                data-endpoint="DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
               value="16"
               data-component="url">
    <br>
<p>The ID of the attendee. Example: <code>16</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>member</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="member"                data-endpoint="DELETEapi-v1-capacity-reservations-attendees--attendee_id-"
               value="16"
               data-component="url">
    <br>
<p>The ID of the ReservationAttendee (pivot record). Example: <code>16</code></p>
            </div>
                    </form>

                <h1 id="group-members">Group Members</h1>

    <p>APIs for managing group members and their roles.</p>

                                <h2 id="group-members-GETapi-v1-groups--group_id--members">List Group Members</h2>

<p>
</p>

<p>Get a list of all members in a group.</p>

<span id="example-requests-GETapi-v1-groups--group_id--members">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/groups/1/members" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/members"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-groups--group_id--members">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-groups--group_id--members" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-groups--group_id--members"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-groups--group_id--members"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-groups--group_id--members" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-groups--group_id--members">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-groups--group_id--members" data-method="GET"
      data-path="api/v1/groups/{group_id}/members"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-groups--group_id--members', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-groups--group_id--members"
                    onclick="tryItOut('GETapi-v1-groups--group_id--members');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-groups--group_id--members"
                    onclick="cancelTryOut('GETapi-v1-groups--group_id--members');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-groups--group_id--members"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/groups/{group_id}/members</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-groups--group_id--members"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-groups--group_id--members"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="GETapi-v1-groups--group_id--members"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="GETapi-v1-groups--group_id--members"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="group-members-POSTapi-v1-groups--group_id--members">Add Members to Group</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Add one or more users to a group.</p>

<span id="example-requests-POSTapi-v1-groups--group_id--members">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/groups/1/members" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"user_ids\": [
        1,
        2
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/members"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "user_ids": [
        1,
        2
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-groups--group_id--members">
</span>
<span id="execution-results-POSTapi-v1-groups--group_id--members" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-groups--group_id--members"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-groups--group_id--members"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-groups--group_id--members" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-groups--group_id--members">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-groups--group_id--members" data-method="POST"
      data-path="api/v1/groups/{group_id}/members"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-groups--group_id--members', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-groups--group_id--members"
                    onclick="tryItOut('POSTapi-v1-groups--group_id--members');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-groups--group_id--members"
                    onclick="cancelTryOut('POSTapi-v1-groups--group_id--members');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-groups--group_id--members"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/groups/{group_id}/members</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-groups--group_id--members"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-groups--group_id--members"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-groups--group_id--members"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="POSTapi-v1-groups--group_id--members"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="POSTapi-v1-groups--group_id--members"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_ids[0]"                data-endpoint="POSTapi-v1-groups--group_id--members"
               data-component="body">
        <input type="number" style="display: none"
               name="user_ids[1]"                data-endpoint="POSTapi-v1-groups--group_id--members"
               data-component="body">
    <br>
<p>Array of user IDs to add.</p>
        </div>
        </form>

                    <h2 id="group-members-PUTapi-v1-groups--group_id--members--member_id-">Update Member Role</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update a member's role within the group.</p>

<span id="example-requests-PUTapi-v1-groups--group_id--members--member_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/groups/1/members/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"role_id\": 2
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/members/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "role_id": 2
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-groups--group_id--members--member_id-">
</span>
<span id="execution-results-PUTapi-v1-groups--group_id--members--member_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-groups--group_id--members--member_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-groups--group_id--members--member_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-groups--group_id--members--member_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-groups--group_id--members--member_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-groups--group_id--members--member_id-" data-method="PUT"
      data-path="api/v1/groups/{group_id}/members/{member_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-groups--group_id--members--member_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-groups--group_id--members--member_id-"
                    onclick="tryItOut('PUTapi-v1-groups--group_id--members--member_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-groups--group_id--members--member_id-"
                    onclick="cancelTryOut('PUTapi-v1-groups--group_id--members--member_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-groups--group_id--members--member_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/groups/{group_id}/members/{member_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>member_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="member_id"                data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the member. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>member</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="member"                data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the GroupUser record. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>role_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="role_id"                data-endpoint="PUTapi-v1-groups--group_id--members--member_id-"
               value="2"
               data-component="body">
    <br>
<p>The new role ID. Example: <code>2</code></p>
        </div>
        </form>

                    <h2 id="group-members-DELETEapi-v1-groups--group_id--members--member_id-">Remove Member from Group</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Remove a member from the group.</p>

<span id="example-requests-DELETEapi-v1-groups--group_id--members--member_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/groups/1/members/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/members/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-groups--group_id--members--member_id-">
</span>
<span id="execution-results-DELETEapi-v1-groups--group_id--members--member_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-groups--group_id--members--member_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-groups--group_id--members--member_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-groups--group_id--members--member_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-groups--group_id--members--member_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-groups--group_id--members--member_id-" data-method="DELETE"
      data-path="api/v1/groups/{group_id}/members/{member_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-groups--group_id--members--member_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-groups--group_id--members--member_id-"
                    onclick="tryItOut('DELETEapi-v1-groups--group_id--members--member_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-groups--group_id--members--member_id-"
                    onclick="cancelTryOut('DELETEapi-v1-groups--group_id--members--member_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-groups--group_id--members--member_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/groups/{group_id}/members/{member_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-groups--group_id--members--member_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-groups--group_id--members--member_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-groups--group_id--members--member_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="DELETEapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>member_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="member_id"                data-endpoint="DELETEapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the member. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="DELETEapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>member</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="member"                data-endpoint="DELETEapi-v1-groups--group_id--members--member_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the GroupUser record. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="group-roles">Group Roles</h1>

    <p>APIs for managing roles within a group.</p>

                                <h2 id="group-roles-GETapi-v1-groups--group_id--roles">List Roles in Group</h2>

<p>
</p>

<p>Get a list of all roles defined in a group.</p>

<span id="example-requests-GETapi-v1-groups--group_id--roles">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/groups/1/roles" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/roles"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-groups--group_id--roles">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-groups--group_id--roles" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-groups--group_id--roles"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-groups--group_id--roles"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-groups--group_id--roles" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-groups--group_id--roles">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-groups--group_id--roles" data-method="GET"
      data-path="api/v1/groups/{group_id}/roles"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-groups--group_id--roles', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-groups--group_id--roles"
                    onclick="tryItOut('GETapi-v1-groups--group_id--roles');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-groups--group_id--roles"
                    onclick="cancelTryOut('GETapi-v1-groups--group_id--roles');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-groups--group_id--roles"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/groups/{group_id}/roles</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-groups--group_id--roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-groups--group_id--roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="GETapi-v1-groups--group_id--roles"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="GETapi-v1-groups--group_id--roles"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="group-roles-POSTapi-v1-groups--group_id--roles">Create Role</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Create a new role within a group.</p>

<span id="example-requests-POSTapi-v1-groups--group_id--roles">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/groups/1/roles" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/roles"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-groups--group_id--roles">
</span>
<span id="execution-results-POSTapi-v1-groups--group_id--roles" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-groups--group_id--roles"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-groups--group_id--roles"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-groups--group_id--roles" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-groups--group_id--roles">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-groups--group_id--roles" data-method="POST"
      data-path="api/v1/groups/{group_id}/roles"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-groups--group_id--roles', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-groups--group_id--roles"
                    onclick="tryItOut('POSTapi-v1-groups--group_id--roles');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-groups--group_id--roles"
                    onclick="cancelTryOut('POSTapi-v1-groups--group_id--roles');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-groups--group_id--roles"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/groups/{group_id}/roles</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-groups--group_id--roles"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-groups--group_id--roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-groups--group_id--roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="POSTapi-v1-groups--group_id--roles"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="POSTapi-v1-groups--group_id--roles"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="group-roles-PUTapi-v1-groups--group_id--roles--role_id-">Update Role</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update an existing role in a group.</p>

<span id="example-requests-PUTapi-v1-groups--group_id--roles--role_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/groups/1/roles/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/roles/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-groups--group_id--roles--role_id-">
</span>
<span id="execution-results-PUTapi-v1-groups--group_id--roles--role_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-groups--group_id--roles--role_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-groups--group_id--roles--role_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-groups--group_id--roles--role_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-groups--group_id--roles--role_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-groups--group_id--roles--role_id-" data-method="PUT"
      data-path="api/v1/groups/{group_id}/roles/{role_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-groups--group_id--roles--role_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-groups--group_id--roles--role_id-"
                    onclick="tryItOut('PUTapi-v1-groups--group_id--roles--role_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-groups--group_id--roles--role_id-"
                    onclick="cancelTryOut('PUTapi-v1-groups--group_id--roles--role_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-groups--group_id--roles--role_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/groups/{group_id}/roles/{role_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-groups--group_id--roles--role_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-groups--group_id--roles--role_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-groups--group_id--roles--role_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="PUTapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>role_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="role_id"                data-endpoint="PUTapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the role. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="PUTapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>role</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="role"                data-endpoint="PUTapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the role. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="group-roles-DELETEapi-v1-groups--group_id--roles--role_id-">Delete Role</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete a role from a group.</p>

<span id="example-requests-DELETEapi-v1-groups--group_id--roles--role_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/groups/1/roles/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1/roles/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-groups--group_id--roles--role_id-">
</span>
<span id="execution-results-DELETEapi-v1-groups--group_id--roles--role_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-groups--group_id--roles--role_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-groups--group_id--roles--role_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-groups--group_id--roles--role_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-groups--group_id--roles--role_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-groups--group_id--roles--role_id-" data-method="DELETE"
      data-path="api/v1/groups/{group_id}/roles/{role_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-groups--group_id--roles--role_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-groups--group_id--roles--role_id-"
                    onclick="tryItOut('DELETEapi-v1-groups--group_id--roles--role_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-groups--group_id--roles--role_id-"
                    onclick="cancelTryOut('DELETEapi-v1-groups--group_id--roles--role_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-groups--group_id--roles--role_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/groups/{group_id}/roles/{role_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-groups--group_id--roles--role_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-groups--group_id--roles--role_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-groups--group_id--roles--role_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="DELETEapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>role_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="role_id"                data-endpoint="DELETEapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the role. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="DELETEapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>role</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="role"                data-endpoint="DELETEapi-v1-groups--group_id--roles--role_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the role. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="groups">Groups</h1>

    <p>APIs for managing groups.</p>

                                <h2 id="groups-GETapi-v1-groups">List Groups</h2>

<p>
</p>

<p>Get a list of all groups with optional filtering and sorting.</p>

<span id="example-requests-GETapi-v1-groups">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/groups?filter%5Bname%5D=architecto&amp;sort=-created_at" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups"
);

const params = {
    "filter[name]": "architecto",
    "sort": "-created_at",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-groups">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Server Error&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-groups" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-groups"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-groups"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-groups" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-groups">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-groups" data-method="GET"
      data-path="api/v1/groups"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-groups', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-groups"
                    onclick="tryItOut('GETapi-v1-groups');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-groups"
                    onclick="cancelTryOut('GETapi-v1-groups');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-groups"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/groups</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>filter[name]</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="filter[name]"                data-endpoint="GETapi-v1-groups"
               value="architecto"
               data-component="query">
    <br>
<p>Filter by name. Example: <code>architecto</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort"                data-endpoint="GETapi-v1-groups"
               value="-created_at"
               data-component="query">
    <br>
<p>Sort by name, created_at, etc. Example: <code>-created_at</code></p>
            </div>
                </form>

                    <h2 id="groups-GETapi-v1-groups--group_id-">View Group</h2>

<p>
</p>

<p>Get detailed information about a specific group.</p>

<span id="example-requests-GETapi-v1-groups--group_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/groups/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-groups--group_id-">
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-groups--group_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-groups--group_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-groups--group_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-groups--group_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-groups--group_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-groups--group_id-" data-method="GET"
      data-path="api/v1/groups/{group_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-groups--group_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-groups--group_id-"
                    onclick="tryItOut('GETapi-v1-groups--group_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-groups--group_id-"
                    onclick="cancelTryOut('GETapi-v1-groups--group_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-groups--group_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/groups/{group_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-groups--group_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-groups--group_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="GETapi-v1-groups--group_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="GETapi-v1-groups--group_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="groups-POSTapi-v1-groups">Create Group</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Create a new group.</p>

<span id="example-requests-POSTapi-v1-groups">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/groups" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-groups">
</span>
<span id="execution-results-POSTapi-v1-groups" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-groups"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-groups"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-groups" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-groups">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-groups" data-method="POST"
      data-path="api/v1/groups"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-groups', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-groups"
                    onclick="tryItOut('POSTapi-v1-groups');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-groups"
                    onclick="cancelTryOut('POSTapi-v1-groups');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-groups"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/groups</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-groups"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="groups-PUTapi-v1-groups--group_id-">Update Group</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update an existing group.</p>

<span id="example-requests-PUTapi-v1-groups--group_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/groups/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-groups--group_id-">
</span>
<span id="execution-results-PUTapi-v1-groups--group_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-groups--group_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-groups--group_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-groups--group_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-groups--group_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-groups--group_id-" data-method="PUT"
      data-path="api/v1/groups/{group_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-groups--group_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-groups--group_id-"
                    onclick="tryItOut('PUTapi-v1-groups--group_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-groups--group_id-"
                    onclick="cancelTryOut('PUTapi-v1-groups--group_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-groups--group_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/groups/{group_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-groups--group_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-groups--group_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-groups--group_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="PUTapi-v1-groups--group_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="PUTapi-v1-groups--group_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="groups-DELETEapi-v1-groups--group_id-">Delete Group</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete a group.</p>

<span id="example-requests-DELETEapi-v1-groups--group_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/groups/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/groups/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-groups--group_id-">
</span>
<span id="execution-results-DELETEapi-v1-groups--group_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-groups--group_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-groups--group_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-groups--group_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-groups--group_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-groups--group_id-" data-method="DELETE"
      data-path="api/v1/groups/{group_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-groups--group_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-groups--group_id-"
                    onclick="tryItOut('DELETEapi-v1-groups--group_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-groups--group_id-"
                    onclick="cancelTryOut('DELETEapi-v1-groups--group_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-groups--group_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/groups/{group_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-groups--group_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-groups--group_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-groups--group_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group_id"                data-endpoint="DELETEapi-v1-groups--group_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="DELETEapi-v1-groups--group_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the group. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="guest-management">Guest Management</h1>

    <p>APIs for managing guests.</p>

                                <h2 id="guest-management-GETapi-v1-guests">List Guests</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get a list of guests.</p>

<span id="example-requests-GETapi-v1-guests">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/guests" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/guests"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-guests">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-guests" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-guests"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-guests"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-guests" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-guests">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-guests" data-method="GET"
      data-path="api/v1/guests"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-guests', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-guests"
                    onclick="tryItOut('GETapi-v1-guests');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-guests"
                    onclick="cancelTryOut('GETapi-v1-guests');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-guests"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/guests</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-guests"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-guests"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-guests"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="guest-management-GETapi-v1-guests--id-">View Guest</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get details of a specific guest.</p>

<span id="example-requests-GETapi-v1-guests--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/guests/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/guests/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-guests--id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-guests--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-guests--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-guests--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-guests--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-guests--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-guests--id-" data-method="GET"
      data-path="api/v1/guests/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-guests--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-guests--id-"
                    onclick="tryItOut('GETapi-v1-guests--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-guests--id-"
                    onclick="cancelTryOut('GETapi-v1-guests--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-guests--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/guests/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-guests--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-guests--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-guests--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-guests--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the guest. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="guest-management-PUTapi-v1-guests--id-">Update Guest</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update an existing guest's information.</p>

<span id="example-requests-PUTapi-v1-guests--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/guests/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/guests/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-guests--id-">
</span>
<span id="execution-results-PUTapi-v1-guests--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-guests--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-guests--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-guests--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-guests--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-guests--id-" data-method="PUT"
      data-path="api/v1/guests/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-guests--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-guests--id-"
                    onclick="tryItOut('PUTapi-v1-guests--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-guests--id-"
                    onclick="cancelTryOut('PUTapi-v1-guests--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-guests--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/guests/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/guests/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-guests--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-guests--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-guests--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-guests--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the guest. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="guest-management-DELETEapi-v1-guests--id-">Delete Guest</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete a guest record.</p>

<span id="example-requests-DELETEapi-v1-guests--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/guests/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/guests/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-guests--id-">
</span>
<span id="execution-results-DELETEapi-v1-guests--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-guests--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-guests--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-guests--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-guests--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-guests--id-" data-method="DELETE"
      data-path="api/v1/guests/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-guests--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-guests--id-"
                    onclick="tryItOut('DELETEapi-v1-guests--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-guests--id-"
                    onclick="cancelTryOut('DELETEapi-v1-guests--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-guests--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/guests/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-guests--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-guests--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-guests--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-guests--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the guest. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="reservation-templates">Reservation Templates</h1>

    <p>APIs for managing recurring/template reservations.</p>

                                <h2 id="reservation-templates-GETapi-v1-reservation-templates">List Reservation Templates</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get a list of reservation templates.</p>

<span id="example-requests-GETapi-v1-reservation-templates">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/reservation-templates" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservation-templates"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-reservation-templates">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-reservation-templates" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-reservation-templates"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-reservation-templates"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-reservation-templates" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-reservation-templates">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-reservation-templates" data-method="GET"
      data-path="api/v1/reservation-templates"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-reservation-templates', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-reservation-templates"
                    onclick="tryItOut('GETapi-v1-reservation-templates');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-reservation-templates"
                    onclick="cancelTryOut('GETapi-v1-reservation-templates');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-reservation-templates"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/reservation-templates</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-reservation-templates"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-reservation-templates"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-reservation-templates"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="reservation-templates-POSTapi-v1-reservation-templates">Create Reservation Template</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Create a new reservation template.</p>

<span id="example-requests-POSTapi-v1-reservation-templates">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/reservation-templates" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservation-templates"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-reservation-templates">
</span>
<span id="execution-results-POSTapi-v1-reservation-templates" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-reservation-templates"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-reservation-templates"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-reservation-templates" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-reservation-templates">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-reservation-templates" data-method="POST"
      data-path="api/v1/reservation-templates"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-reservation-templates', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-reservation-templates"
                    onclick="tryItOut('POSTapi-v1-reservation-templates');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-reservation-templates"
                    onclick="cancelTryOut('POSTapi-v1-reservation-templates');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-reservation-templates"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/reservation-templates</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-reservation-templates"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-reservation-templates"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-reservation-templates"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="reservation-templates-GETapi-v1-reservation-templates--id-">View Reservation Template</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get details of a specific reservation template.</p>

<span id="example-requests-GETapi-v1-reservation-templates--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/reservation-templates/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservation-templates/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-reservation-templates--id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-reservation-templates--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-reservation-templates--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-reservation-templates--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-reservation-templates--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-reservation-templates--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-reservation-templates--id-" data-method="GET"
      data-path="api/v1/reservation-templates/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-reservation-templates--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-reservation-templates--id-"
                    onclick="tryItOut('GETapi-v1-reservation-templates--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-reservation-templates--id-"
                    onclick="cancelTryOut('GETapi-v1-reservation-templates--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-reservation-templates--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/reservation-templates/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-reservation-templates--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-reservation-templates--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-reservation-templates--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-reservation-templates--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation template. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="reservation-templates-PUTapi-v1-reservation-templates--id-">Update Reservation Template</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update an existing reservation template.</p>

<span id="example-requests-PUTapi-v1-reservation-templates--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/reservation-templates/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservation-templates/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-reservation-templates--id-">
</span>
<span id="execution-results-PUTapi-v1-reservation-templates--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-reservation-templates--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-reservation-templates--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-reservation-templates--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-reservation-templates--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-reservation-templates--id-" data-method="PUT"
      data-path="api/v1/reservation-templates/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-reservation-templates--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-reservation-templates--id-"
                    onclick="tryItOut('PUTapi-v1-reservation-templates--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-reservation-templates--id-"
                    onclick="cancelTryOut('PUTapi-v1-reservation-templates--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-reservation-templates--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/reservation-templates/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/reservation-templates/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-reservation-templates--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-reservation-templates--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-reservation-templates--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-reservation-templates--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation template. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="reservation-templates-DELETEapi-v1-reservation-templates--id-">Delete Reservation Template</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete a reservation template.</p>

<span id="example-requests-DELETEapi-v1-reservation-templates--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/reservation-templates/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservation-templates/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-reservation-templates--id-">
</span>
<span id="execution-results-DELETEapi-v1-reservation-templates--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-reservation-templates--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-reservation-templates--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-reservation-templates--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-reservation-templates--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-reservation-templates--id-" data-method="DELETE"
      data-path="api/v1/reservation-templates/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-reservation-templates--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-reservation-templates--id-"
                    onclick="tryItOut('DELETEapi-v1-reservation-templates--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-reservation-templates--id-"
                    onclick="cancelTryOut('DELETEapi-v1-reservation-templates--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-reservation-templates--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/reservation-templates/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-reservation-templates--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-reservation-templates--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-reservation-templates--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-reservation-templates--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation template. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="reservations">Reservations</h1>

    <p>APIs for managing reservations.</p>

                                <h2 id="reservations-GETapi-v1-reservations">List Reservations</h2>

<p>
</p>

<p>Get a list of reservations with optional filtering and sorting.</p>

<span id="example-requests-GETapi-v1-reservations">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/reservations" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservations"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-reservations">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 2,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 3,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 4,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 5,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 6,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 7,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 8,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 9,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 10,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 11,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 12,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 13,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 14,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 15,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 16,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 17,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 18,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 19,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 20,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 21,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 22,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 23,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T07:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 24,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 25,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 26,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 27,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 28,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 29,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 30,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 31,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 32,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 33,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 34,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 35,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 36,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 37,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 38,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 39,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 40,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 41,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 42,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 43,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 44,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 45,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-02T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-02T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 46,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-02T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-02T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 47,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 48,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 49,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 50,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-04T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-04T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 51,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-04T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-04T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 52,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 53,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 54,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-06T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-06T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 55,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-06T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-06T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 56,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 57,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T08:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 58,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 59,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-08T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-08T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 60,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-08T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-08T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 61,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-08T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-08T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 62,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-09T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-09T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 63,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-09T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-09T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 64,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-09T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-09T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 65,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 66,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 67,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-11T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-11T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 68,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-11T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-11T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 69,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-11T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-11T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 70,
            &quot;sport_field_id&quot;: 1,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-12T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-12T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 71,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 72,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 73,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 74,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 75,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 76,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 77,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 78,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 79,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 80,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T13:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 81,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 82,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 83,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 84,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 85,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 86,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 87,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 88,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 89,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 90,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 91,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 92,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 93,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 94,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 95,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 96,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T08:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 97,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 98,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 99,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 100,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 101,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 102,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 103,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 104,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 105,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 106,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 107,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 108,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 109,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 110,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 111,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 112,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T08:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 113,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 114,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 115,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 116,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 117,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-02T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-02T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 118,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-02T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-02T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 119,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-02T13:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-02T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 120,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 121,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 122,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 123,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-04T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-04T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 124,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-04T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-04T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 125,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 126,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 127,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 128,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-06T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-06T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 129,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-06T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-06T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 130,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 131,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 132,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 133,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-08T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-08T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 134,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-08T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-08T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 135,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-09T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-09T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 136,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-09T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-09T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 137,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 138,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 139,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-11T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-11T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 140,
            &quot;sport_field_id&quot;: 6,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-11T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-11T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 141,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 142,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 143,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 144,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 145,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 146,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 147,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 148,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 149,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 150,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 151,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 152,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T07:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 153,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 154,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 155,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 156,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 157,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 158,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 159,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 160,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 161,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 162,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 163,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 164,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 165,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 166,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T08:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 167,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 168,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 169,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 170,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 171,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 172,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 173,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 174,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 175,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 176,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 177,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 178,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 179,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 180,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 181,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 182,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T07:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 183,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 184,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 185,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 186,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 187,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 188,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 189,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 190,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 191,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 192,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 193,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 194,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 195,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 196,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 197,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 198,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 199,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 200,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 201,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 202,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 203,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 204,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 205,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 206,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 207,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 208,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 209,
            &quot;sport_field_id&quot;: 4,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 210,
            &quot;sport_field_id&quot;: 3,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 211,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 212,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-15T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-15T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 213,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 214,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-16T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-16T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 215,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 216,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T08:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 217,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-17T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-17T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 218,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 219,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-18T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-18T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 220,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 221,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 222,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-19T13:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-19T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 223,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 224,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-20T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-20T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 225,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 226,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 227,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-21T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-21T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 228,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 229,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-22T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-22T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 230,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 231,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 232,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 233,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 234,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 235,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 236,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 237,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 238,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 239,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T08:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 240,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 241,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-27T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-27T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 242,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 243,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-28T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-28T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 244,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 245,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 246,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-29T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-29T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 247,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 248,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 249,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 250,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 251,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T10:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 252,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 253,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-01T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-01T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 254,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-02T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-02T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 255,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-02T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-02T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 256,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 257,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 258,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 259,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 260,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-04T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-04T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 261,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-04T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-04T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 262,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-04T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-04T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 263,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 264,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 265,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 266,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-05T13:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-05T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 267,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-06T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-06T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 268,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-06T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-06T11:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 269,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-06T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-06T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 270,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 271,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 272,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-08T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-08T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 273,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-08T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-08T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 274,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-09T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-09T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 275,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-09T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-09T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 276,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 277,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T10:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 278,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 279,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-11T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-11T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 280,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-11T12:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-11T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:14.000000Z&quot;
        },
        {
            &quot;id&quot;: 282,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-12T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-12T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 283,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-13T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-13T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 284,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-13T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-13T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 285,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-13T14:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-13T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 286,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-14T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-14T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 287,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-14T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-14T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 288,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-14T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-14T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 289,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-15T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-15T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 290,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-15T07:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-15T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 291,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-15T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-15T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 292,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-16T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-16T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 293,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-16T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-16T13:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 294,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-17T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-17T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 295,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-17T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-17T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 296,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-18T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-18T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:15.000000Z&quot;
        },
        {
            &quot;id&quot;: 297,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-19T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-19T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 298,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 6,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-19T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-19T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 299,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 7,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-19T13:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-19T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;11.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 300,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 8,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-20T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-20T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 302,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 10,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-21T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-21T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 303,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 11,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-21T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-21T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 304,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 12,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-21T13:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-21T14:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 305,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 13,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-22T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-22T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 306,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 14,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-22T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-22T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 307,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-22T13:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-22T14:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;12.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 308,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-23T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-23T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 309,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-23T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-23T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 310,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-24T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-24T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 311,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-24T12:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-24T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 312,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-24T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-24T16:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 313,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-25T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-25T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 314,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 4,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-25T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-25T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;13.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 316,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 5,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-26T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-26T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 317,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 6,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-26T11:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-26T12:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;6.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 318,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 6,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-27T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-27T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 319,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 7,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-27T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-27T09:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 320,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 7,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-27T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-27T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 321,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 8,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-28T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-28T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;15.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 322,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 8,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-28T09:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-28T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;7.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 323,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 9,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-28T13:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-28T15:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 324,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 9,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-29T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-29T07:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;
        },
        {
            &quot;id&quot;: 326,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 10,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-29T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-29T13:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:16.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;
        },
        {
            &quot;id&quot;: 327,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 11,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-29T14:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-29T15:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;
        },
        {
            &quot;id&quot;: 328,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 11,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-30T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-30T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;10.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;
        },
        {
            &quot;id&quot;: 330,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 12,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-31T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-31T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;9.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;
        },
        {
            &quot;id&quot;: 335,
            &quot;sport_field_id&quot;: 2,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 15,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-06-02T06:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-06-02T07:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;14.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:17.000000Z&quot;
        },
        {
            &quot;id&quot;: 338,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Guest&quot;,
            &quot;reserver_id&quot;: 16,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T10:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T11:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-21T19:18:46.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-21T19:18:33.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T19:20:02.000000Z&quot;
        },
        {
            &quot;id&quot;: 339,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Capacity&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T07:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T08:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:17:27.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:17:27.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:17:27.000000Z&quot;
        },
        {
            &quot;id&quot;: 340,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-26T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-26T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;
        },
        {
            &quot;id&quot;: 341,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-03T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-03T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;
        },
        {
            &quot;id&quot;: 342,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-10T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-10T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;
        },
        {
            &quot;id&quot;: 343,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-17T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-17T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;
        },
        {
            &quot;id&quot;: 344,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-24T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-24T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;
        },
        {
            &quot;id&quot;: 345,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-31T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-31T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;
        },
        {
            &quot;id&quot;: 346,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-06-07T07:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-06-07T08:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:52:34.000000Z&quot;
        },
        {
            &quot;id&quot;: 349,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-23T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-23T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 350,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-30T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-30T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 351,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-07T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-07T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 352,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-14T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-14T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 353,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-21T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-21T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 354,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-05-28T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-05-28T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 355,
            &quot;sport_field_id&quot;: 8,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 3,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-06-04T08:00:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-06-04T09:00:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;1.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-22T16:56:41.000000Z&quot;
        },
        {
            &quot;id&quot;: 359,
            &quot;sport_field_id&quot;: 7,
            &quot;reserver_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;reserver_id&quot;: 1,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-24T11:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-24T12:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-23T06:31:52.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-23T06:31:52.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-23T06:31:52.000000Z&quot;
        },
        {
            &quot;id&quot;: 360,
            &quot;sport_field_id&quot;: 7,
            &quot;reserver_type&quot;: &quot;App\\Models\\Group&quot;,
            &quot;reserver_id&quot;: 2,
            &quot;type&quot;: &quot;Normal&quot;,
            &quot;start_time&quot;: &quot;2026-04-25T09:30:00.000000Z&quot;,
            &quot;end_time&quot;: &quot;2026-04-25T10:30:00.000000Z&quot;,
            &quot;total_cost&quot;: &quot;8.00&quot;,
            &quot;verified_at&quot;: &quot;2026-04-23T06:40:50.000000Z&quot;,
            &quot;created_at&quot;: &quot;2026-04-23T06:40:50.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-23T06:40:50.000000Z&quot;
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-reservations" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-reservations"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-reservations"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-reservations" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-reservations">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-reservations" data-method="GET"
      data-path="api/v1/reservations"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-reservations', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-reservations"
                    onclick="tryItOut('GETapi-v1-reservations');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-reservations"
                    onclick="cancelTryOut('GETapi-v1-reservations');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-reservations"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/reservations</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-reservations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-reservations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="reservations-GETapi-v1-reservations-calendar">Calendar Data</h2>

<p>
</p>

<p>Get calendar data for a sport field and date range.</p>

<span id="example-requests-GETapi-v1-reservations-calendar">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/reservations/calendar?sport_field_id=16&amp;start=architecto&amp;end=architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"sport_field_id\": \"architecto\",
    \"start\": \"2026-04-23T19:21:15\",
    \"end\": \"2026-04-23T19:21:15\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservations/calendar"
);

const params = {
    "sport_field_id": "16",
    "start": "architecto",
    "end": "architecto",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "sport_field_id": "architecto",
    "start": "2026-04-23T19:21:15",
    "end": "2026-04-23T19:21:15"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-reservations-calendar">
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Vybran&yacute; sport field id je neplatn&yacute;.&quot;,
    &quot;errors&quot;: {
        &quot;sport_field_id&quot;: [
            &quot;Vybran&yacute; sport field id je neplatn&yacute;.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-reservations-calendar" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-reservations-calendar"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-reservations-calendar"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-reservations-calendar" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-reservations-calendar">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-reservations-calendar" data-method="GET"
      data-path="api/v1/reservations/calendar"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-reservations-calendar', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-reservations-calendar"
                    onclick="tryItOut('GETapi-v1-reservations-calendar');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-reservations-calendar"
                    onclick="cancelTryOut('GETapi-v1-reservations-calendar');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-reservations-calendar"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/reservations/calendar</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-reservations-calendar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-reservations-calendar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sport_field_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field_id"                data-endpoint="GETapi-v1-reservations-calendar"
               value="16"
               data-component="query">
    <br>
<p>required. Example: <code>16</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>start</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start"                data-endpoint="GETapi-v1-reservations-calendar"
               value="architecto"
               data-component="query">
    <br>
<p>date (Y-m-d). Example: <code>architecto</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>end</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end"                data-endpoint="GETapi-v1-reservations-calendar"
               value="architecto"
               data-component="query">
    <br>
<p>date (Y-m-d). Example: <code>architecto</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sport_field_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sport_field_id"                data-endpoint="GETapi-v1-reservations-calendar"
               value="architecto"
               data-component="body">
    <br>
<p>The <code>id</code> of an existing record in the sport_fields table. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start"                data-endpoint="GETapi-v1-reservations-calendar"
               value="2026-04-23T19:21:15"
               data-component="body">
    <br>
<p>Pole value musí být platné datum. Example: <code>2026-04-23T19:21:15</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end"                data-endpoint="GETapi-v1-reservations-calendar"
               value="2026-04-23T19:21:15"
               data-component="body">
    <br>
<p>Pole value musí být platné datum. Example: <code>2026-04-23T19:21:15</code></p>
        </div>
        </form>

                    <h2 id="reservations-GETapi-v1-reservations--reservation_id-">View Reservation</h2>

<p>
</p>

<p>Get details of a specific reservation.</p>

<span id="example-requests-GETapi-v1-reservations--reservation_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/reservations/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservations/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-reservations--reservation_id-">
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-reservations--reservation_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-reservations--reservation_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-reservations--reservation_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-reservations--reservation_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-reservations--reservation_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-reservations--reservation_id-" data-method="GET"
      data-path="api/v1/reservations/{reservation_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-reservations--reservation_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-reservations--reservation_id-"
                    onclick="tryItOut('GETapi-v1-reservations--reservation_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-reservations--reservation_id-"
                    onclick="cancelTryOut('GETapi-v1-reservations--reservation_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-reservations--reservation_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/reservations/{reservation_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-reservations--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-reservations--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>reservation_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="reservation_id"                data-endpoint="GETapi-v1-reservations--reservation_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="reservations-POSTapi-v1-reservations">Create Reservation</h2>

<p>
</p>

<p>Create a new reservation. Can be as an authenticated user or a guest.</p>

<span id="example-requests-POSTapi-v1-reservations">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/reservations" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"sport_field_id\": 16,
    \"date\": \"architecto\",
    \"start_time\": \"architecto\",
    \"end_time\": \"architecto\",
    \"type\": \"architecto\",
    \"reserver_type\": \"architecto\",
    \"reserver_id\": 16,
    \"guest_data\": []
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservations"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "sport_field_id": 16,
    "date": "architecto",
    "start_time": "architecto",
    "end_time": "architecto",
    "type": "architecto",
    "reserver_type": "architecto",
    "reserver_id": 16,
    "guest_data": []
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-reservations">
</span>
<span id="execution-results-POSTapi-v1-reservations" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-reservations"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-reservations"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-reservations" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-reservations">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-reservations" data-method="POST"
      data-path="api/v1/reservations"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-reservations', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-reservations"
                    onclick="tryItOut('POSTapi-v1-reservations');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-reservations"
                    onclick="cancelTryOut('POSTapi-v1-reservations');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-reservations"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/reservations</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-reservations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-reservations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sport_field_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field_id"                data-endpoint="POSTapi-v1-reservations"
               value="16"
               data-component="body">
    <br>
<p>The sport field ID. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="POSTapi-v1-reservations"
               value="architecto"
               data-component="body">
    <br>
<p>The date (Y-m-d). Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start_time</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start_time"                data-endpoint="POSTapi-v1-reservations"
               value="architecto"
               data-component="body">
    <br>
<p>The start time (H:i). Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end_time</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end_time"                data-endpoint="POSTapi-v1-reservations"
               value="architecto"
               data-component="body">
    <br>
<p>The end time (H:i). Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="POSTapi-v1-reservations"
               value="architecto"
               data-component="body">
    <br>
<p>One of: Normal, Capacity, Unavailability. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>reserver_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="reserver_type"                data-endpoint="POSTapi-v1-reservations"
               value="architecto"
               data-component="body">
    <br>
<p>App\Models\User or App\Models\Group or App\Models\Guest. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>reserver_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="reserver_id"                data-endpoint="POSTapi-v1-reservations"
               value="16"
               data-component="body">
    <br>
<p>The ID of the reserver. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>guest_data</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="guest_data"                data-endpoint="POSTapi-v1-reservations"
               value=""
               data-component="body">
    <br>
<p>optional Required if reserver_type is Guest.</p>
        </div>
        </form>

                    <h2 id="reservations-POSTapi-v1-reservations-verify-guest--reservation_id-">Verify Guest Reservation</h2>

<p>
</p>

<p>Verify a guest reservation via email hash.</p>

<span id="example-requests-POSTapi-v1-reservations-verify-guest--reservation_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/reservations/verify-guest/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservations/verify-guest/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-reservations-verify-guest--reservation_id-">
</span>
<span id="execution-results-POSTapi-v1-reservations-verify-guest--reservation_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-reservations-verify-guest--reservation_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-reservations-verify-guest--reservation_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-reservations-verify-guest--reservation_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-reservations-verify-guest--reservation_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-reservations-verify-guest--reservation_id-" data-method="POST"
      data-path="api/v1/reservations/verify-guest/{reservation_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-reservations-verify-guest--reservation_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-reservations-verify-guest--reservation_id-"
                    onclick="tryItOut('POSTapi-v1-reservations-verify-guest--reservation_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-reservations-verify-guest--reservation_id-"
                    onclick="cancelTryOut('POSTapi-v1-reservations-verify-guest--reservation_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-reservations-verify-guest--reservation_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/reservations/verify-guest/{reservation_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-reservations-verify-guest--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-reservations-verify-guest--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>reservation_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="reservation_id"                data-endpoint="POSTapi-v1-reservations-verify-guest--reservation_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>reservation</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="reservation"                data-endpoint="POSTapi-v1-reservations-verify-guest--reservation_id-"
               value="16"
               data-component="url">
    <br>
<p>required. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="reservations-GETapi-v1-my-reservations">List My Reservations</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get a list of the authenticated user's reservations.</p>

<span id="example-requests-GETapi-v1-my-reservations">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/my-reservations" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/my-reservations"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-my-reservations">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-my-reservations" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-my-reservations"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-my-reservations"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-my-reservations" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-my-reservations">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-my-reservations" data-method="GET"
      data-path="api/v1/my-reservations"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-my-reservations', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-my-reservations"
                    onclick="tryItOut('GETapi-v1-my-reservations');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-my-reservations"
                    onclick="cancelTryOut('GETapi-v1-my-reservations');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-my-reservations"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/my-reservations</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-my-reservations"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-my-reservations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-my-reservations"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="reservations-PUTapi-v1-reservations--reservation_id-">Update Reservation</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update an existing reservation.</p>

<span id="example-requests-PUTapi-v1-reservations--reservation_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/reservations/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservations/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-reservations--reservation_id-">
</span>
<span id="execution-results-PUTapi-v1-reservations--reservation_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-reservations--reservation_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-reservations--reservation_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-reservations--reservation_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-reservations--reservation_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-reservations--reservation_id-" data-method="PUT"
      data-path="api/v1/reservations/{reservation_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-reservations--reservation_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-reservations--reservation_id-"
                    onclick="tryItOut('PUTapi-v1-reservations--reservation_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-reservations--reservation_id-"
                    onclick="cancelTryOut('PUTapi-v1-reservations--reservation_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-reservations--reservation_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/reservations/{reservation_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-reservations--reservation_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-reservations--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-reservations--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>reservation_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="reservation_id"                data-endpoint="PUTapi-v1-reservations--reservation_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="reservations-DELETEapi-v1-reservations--reservation_id-">Delete Reservation</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete a reservation.</p>

<span id="example-requests-DELETEapi-v1-reservations--reservation_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/reservations/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/reservations/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-reservations--reservation_id-">
</span>
<span id="execution-results-DELETEapi-v1-reservations--reservation_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-reservations--reservation_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-reservations--reservation_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-reservations--reservation_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-reservations--reservation_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-reservations--reservation_id-" data-method="DELETE"
      data-path="api/v1/reservations/{reservation_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-reservations--reservation_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-reservations--reservation_id-"
                    onclick="tryItOut('DELETEapi-v1-reservations--reservation_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-reservations--reservation_id-"
                    onclick="cancelTryOut('DELETEapi-v1-reservations--reservation_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-reservations--reservation_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/reservations/{reservation_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-reservations--reservation_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-reservations--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-reservations--reservation_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>reservation_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="reservation_id"                data-endpoint="DELETEapi-v1-reservations--reservation_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the reservation. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="reservations-GETapi-v1-search-reservers">Search Reservers</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Search for users or groups that can be used as reservers.</p>

<span id="example-requests-GETapi-v1-search-reservers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/search-reservers?search=architecto" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"search\": \"bngz\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/search-reservers"
);

const params = {
    "search": "architecto",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "search": "bngz"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-search-reservers">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-search-reservers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-search-reservers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-search-reservers"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-search-reservers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-search-reservers">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-search-reservers" data-method="GET"
      data-path="api/v1/search-reservers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-search-reservers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-search-reservers"
                    onclick="tryItOut('GETapi-v1-search-reservers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-search-reservers"
                    onclick="cancelTryOut('GETapi-v1-search-reservers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-search-reservers"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/search-reservers</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-search-reservers"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-search-reservers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-search-reservers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-search-reservers"
               value="architecto"
               data-component="query">
    <br>
<p>required. Example: <code>architecto</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-search-reservers"
               value="bngz"
               data-component="body">
    <br>
<p>Pole value musí mít alespoň 2 znaků. Example: <code>bngz</code></p>
        </div>
        </form>

                <h1 id="settings">Settings</h1>

    <p>APIs for managing system settings.</p>

                                <h2 id="settings-GETapi-v1-settings">List Settings</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get a list of all system settings.</p>

<span id="example-requests-GETapi-v1-settings">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/settings" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/settings"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-settings">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-settings" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-settings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-settings"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-settings" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-settings">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-settings" data-method="GET"
      data-path="api/v1/settings"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-settings', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-settings"
                    onclick="tryItOut('GETapi-v1-settings');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-settings"
                    onclick="cancelTryOut('GETapi-v1-settings');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-settings"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/settings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-settings"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-settings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-settings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="settings-PUTapi-v1-settings">Update Setting</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update a specific system setting.</p>

<span id="example-requests-PUTapi-v1-settings">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/settings" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"key\": \"architecto\",
    \"value\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/settings"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "key": "architecto",
    "value": "architecto"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-settings">
</span>
<span id="execution-results-PUTapi-v1-settings" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-settings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-settings"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-settings" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-settings">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-settings" data-method="PUT"
      data-path="api/v1/settings"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-settings', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-settings"
                    onclick="tryItOut('PUTapi-v1-settings');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-settings"
                    onclick="cancelTryOut('PUTapi-v1-settings');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-settings"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/settings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-settings"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-settings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-settings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>key</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="key"                data-endpoint="PUTapi-v1-settings"
               value="architecto"
               data-component="body">
    <br>
<p>The setting key. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>value</code></b>&nbsp;&nbsp;
<small>mixed</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="value"                data-endpoint="PUTapi-v1-settings"
               value="architecto"
               data-component="body">
    <br>
<p>The new value. Example: <code>architecto</code></p>
        </div>
        </form>

                <h1 id="sport-fields">Sport Fields</h1>

    <p>APIs for managing sport fields.</p>

                                <h2 id="sport-fields-GETapi-v1-sport-fields">List Sport Fields</h2>

<p>
</p>

<p>Get a list of all sport fields with optional filtering and sorting.</p>

<span id="example-requests-GETapi-v1-sport-fields">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/sport-fields?filter%5Bname%5D=architecto&amp;sort=-created_at" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/sport-fields"
);

const params = {
    "filter[name]": "architecto",
    "sort": "-created_at",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sport-fields">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;Volleyball Court&quot;,
            &quot;description&quot;: &quot;Eos natus accusantium necessitatibus ducimus non sit. Nostrum dolorem ea nostrum et temporibus odit asperiores consectetur. Quam est odit quisquam. Culpa temporibus explicabo enim quis hic dolore quod.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        },
        {
            &quot;id&quot;: 2,
            &quot;name&quot;: &quot;Main Gym&quot;,
            &quot;description&quot;: &quot;Officia facilis sit sed voluptatum debitis qui. Accusamus saepe et minima ex. Placeat est explicabo id. Quo consequatur iure sit tenetur dolore autem qui.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        },
        {
            &quot;id&quot;: 3,
            &quot;name&quot;: &quot;Tennis Court 1&quot;,
            &quot;description&quot;: &quot;Sint id deserunt velit quis dolores aut. Quisquam temporibus illo exercitationem doloribus non natus accusamus. Id eum impedit eum eum eos molestiae. Error incidunt quidem voluptatem consequuntur.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        },
        {
            &quot;id&quot;: 4,
            &quot;name&quot;: &quot;Tennis Court 2&quot;,
            &quot;description&quot;: &quot;Magni officiis autem ea eligendi reiciendis corporis. Temporibus repellat est quia modi quae autem. Rerum similique odio magnam quam distinctio facere autem provident. Quisquam ipsa tenetur pariatur.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        },
        {
            &quot;id&quot;: 5,
            &quot;name&quot;: &quot;Basketball Court&quot;,
            &quot;description&quot;: &quot;Mollitia iure non enim. Neque cum doloribus modi laudantium dolores officiis. Voluptatem fugit voluptatem enim neque blanditiis nobis similique optio. Esse voluptas tempore cum libero.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        },
        {
            &quot;id&quot;: 6,
            &quot;name&quot;: &quot;Soccer Field&quot;,
            &quot;description&quot;: &quot;Quas omnis assumenda adipisci enim. Ducimus et qui facere omnis consectetur inventore. Voluptate quia qui beatae. Officia eos recusandae eum.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        },
        {
            &quot;id&quot;: 7,
            &quot;name&quot;: &quot;Swimming Pool&quot;,
            &quot;description&quot;: &quot;Officia sunt sint iste dolor. Et voluptatibus earum et aliquam modi. Delectus fugit quibusdam quod voluptatem sit porro. Reiciendis voluptatibus odio numquam quod quia delectus.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        },
        {
            &quot;id&quot;: 8,
            &quot;name&quot;: &quot;Fitness Studio&quot;,
            &quot;description&quot;: &quot;Consequatur eum et assumenda id a. Qui vel alias ipsa non. Ut officiis asperiores culpa pariatur. Inventore voluptatem accusamus aliquid neque.&quot;,
            &quot;image_url&quot;: null,
            &quot;opening_hours&quot;: [
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;16:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;17:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                },
                {
                    &quot;open&quot;: &quot;08:00&quot;,
                    &quot;close&quot;: &quot;18:00&quot;,
                    &quot;closed&quot;: false
                }
            ],
            &quot;created_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-04-21T16:44:13.000000Z&quot;
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sport-fields" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sport-fields"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sport-fields"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sport-fields" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sport-fields">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sport-fields" data-method="GET"
      data-path="api/v1/sport-fields"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sport-fields', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sport-fields"
                    onclick="tryItOut('GETapi-v1-sport-fields');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sport-fields"
                    onclick="cancelTryOut('GETapi-v1-sport-fields');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sport-fields"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sport-fields</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sport-fields"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sport-fields"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>filter[name]</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="filter[name]"                data-endpoint="GETapi-v1-sport-fields"
               value="architecto"
               data-component="query">
    <br>
<p>Filter by name. Example: <code>architecto</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort"                data-endpoint="GETapi-v1-sport-fields"
               value="-created_at"
               data-component="query">
    <br>
<p>Sort by name, created_at, etc. Example: <code>-created_at</code></p>
            </div>
                </form>

                    <h2 id="sport-fields-GETapi-v1-sport-fields--sport_field_id-">View Sport Field</h2>

<p>
</p>

<p>Get detailed information about a specific sport field.</p>

<span id="example-requests-GETapi-v1-sport-fields--sport_field_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/sport-fields/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/sport-fields/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sport-fields--sport_field_id-">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Server Error&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sport-fields--sport_field_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sport-fields--sport_field_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sport-fields--sport_field_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sport-fields--sport_field_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sport-fields--sport_field_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sport-fields--sport_field_id-" data-method="GET"
      data-path="api/v1/sport-fields/{sport_field_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sport-fields--sport_field_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sport-fields--sport_field_id-"
                    onclick="tryItOut('GETapi-v1-sport-fields--sport_field_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sport-fields--sport_field_id-"
                    onclick="cancelTryOut('GETapi-v1-sport-fields--sport_field_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sport-fields--sport_field_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sport-fields/{sport_field_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sport-fields--sport_field_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sport-fields--sport_field_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sport_field_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field_id"                data-endpoint="GETapi-v1-sport-fields--sport_field_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the sport field. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sport_field</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field"                data-endpoint="GETapi-v1-sport-fields--sport_field_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the sport field. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="sport-fields-POSTapi-v1-sport-fields">Create Sport Field</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Create a new sport field.</p>

<span id="example-requests-POSTapi-v1-sport-fields">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/sport-fields" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/sport-fields"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-sport-fields">
</span>
<span id="execution-results-POSTapi-v1-sport-fields" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-sport-fields"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-sport-fields"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-sport-fields" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-sport-fields">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-sport-fields" data-method="POST"
      data-path="api/v1/sport-fields"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-sport-fields', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-sport-fields"
                    onclick="tryItOut('POSTapi-v1-sport-fields');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-sport-fields"
                    onclick="cancelTryOut('POSTapi-v1-sport-fields');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-sport-fields"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/sport-fields</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-sport-fields"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-sport-fields"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-sport-fields"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="sport-fields-PUTapi-v1-sport-fields--sport_field_id-">Update Sport Field</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update an existing sport field.</p>

<span id="example-requests-PUTapi-v1-sport-fields--sport_field_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/sport-fields/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/sport-fields/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-sport-fields--sport_field_id-">
</span>
<span id="execution-results-PUTapi-v1-sport-fields--sport_field_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-sport-fields--sport_field_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-sport-fields--sport_field_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-sport-fields--sport_field_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-sport-fields--sport_field_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-sport-fields--sport_field_id-" data-method="PUT"
      data-path="api/v1/sport-fields/{sport_field_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-sport-fields--sport_field_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-sport-fields--sport_field_id-"
                    onclick="tryItOut('PUTapi-v1-sport-fields--sport_field_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-sport-fields--sport_field_id-"
                    onclick="cancelTryOut('PUTapi-v1-sport-fields--sport_field_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-sport-fields--sport_field_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/sport-fields/{sport_field_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-sport-fields--sport_field_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-sport-fields--sport_field_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-sport-fields--sport_field_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sport_field_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field_id"                data-endpoint="PUTapi-v1-sport-fields--sport_field_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the sport field. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sport_field</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field"                data-endpoint="PUTapi-v1-sport-fields--sport_field_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the sport field. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="sport-fields-DELETEapi-v1-sport-fields--sport_field_id-">Delete Sport Field</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete a sport field.</p>

<span id="example-requests-DELETEapi-v1-sport-fields--sport_field_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/sport-fields/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/sport-fields/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-sport-fields--sport_field_id-">
</span>
<span id="execution-results-DELETEapi-v1-sport-fields--sport_field_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-sport-fields--sport_field_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-sport-fields--sport_field_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-sport-fields--sport_field_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-sport-fields--sport_field_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-sport-fields--sport_field_id-" data-method="DELETE"
      data-path="api/v1/sport-fields/{sport_field_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-sport-fields--sport_field_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-sport-fields--sport_field_id-"
                    onclick="tryItOut('DELETEapi-v1-sport-fields--sport_field_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-sport-fields--sport_field_id-"
                    onclick="cancelTryOut('DELETEapi-v1-sport-fields--sport_field_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-sport-fields--sport_field_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/sport-fields/{sport_field_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-sport-fields--sport_field_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-sport-fields--sport_field_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-sport-fields--sport_field_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sport_field_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field_id"                data-endpoint="DELETEapi-v1-sport-fields--sport_field_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the sport field. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sport_field</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="sport_field"                data-endpoint="DELETEapi-v1-sport-fields--sport_field_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the sport field. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="user-management">User Management</h1>

    <p>APIs for managing users (admin and profile).</p>

                                <h2 id="user-management-GETapi-v1-users">List Users</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get a list of users.</p>

<span id="example-requests-GETapi-v1-users">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/users" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/users"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-users">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-users" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-users"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-users"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-users" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-users">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-users" data-method="GET"
      data-path="api/v1/users"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-users', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-users"
                    onclick="tryItOut('GETapi-v1-users');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-users"
                    onclick="cancelTryOut('GETapi-v1-users');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-users"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/users</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-users"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="user-management-GETapi-v1-users--id-">View User</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Get details of a specific user.</p>

<span id="example-requests-GETapi-v1-users--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/users/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/users/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-users--id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-users--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-users--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-users--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-users--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-users--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-users--id-" data-method="GET"
      data-path="api/v1/users/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-users--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-users--id-"
                    onclick="tryItOut('GETapi-v1-users--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-users--id-"
                    onclick="cancelTryOut('GETapi-v1-users--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-users--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/users/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-users--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-users--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-users--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-users--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="user-management-PUTapi-v1-users--id-">Update User Profile</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Update an existing user's profile.</p>

<span id="example-requests-PUTapi-v1-users--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/users/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/users/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-users--id-">
</span>
<span id="execution-results-PUTapi-v1-users--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-users--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-users--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-users--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-users--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-users--id-" data-method="PUT"
      data-path="api/v1/users/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-users--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-users--id-"
                    onclick="tryItOut('PUTapi-v1-users--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-users--id-"
                    onclick="cancelTryOut('PUTapi-v1-users--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-users--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/users/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/users/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-users--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-users--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-users--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-users--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="user-management-DELETEapi-v1-users--id-">Delete User</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Delete a user account.</p>

<span id="example-requests-DELETEapi-v1-users--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/users/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/users/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-users--id-">
</span>
<span id="execution-results-DELETEapi-v1-users--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-users--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-users--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-users--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-users--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-users--id-" data-method="DELETE"
      data-path="api/v1/users/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-users--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-users--id-"
                    onclick="tryItOut('DELETEapi-v1-users--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-users--id-"
                    onclick="cancelTryOut('DELETEapi-v1-users--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-users--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/users/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-users--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-users--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-users--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-users--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>1</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
