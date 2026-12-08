// !!! INTENTIONALLY INSECURE / BAD DEMO CODE - DO NOT DEPLOY !!!
// Planted: eval, DOM XSS (innerHTML, document.write), == instead of ===, var, unused vars,
// hardcoded secrets, Math.random for tokens, tokens in localStorage, debugger, console.log,
// postMessage to '*', callback hell, high cognitive complexity, empty catch, dead code

var API_KEY = "sk_live_DEMO0000000000000000000000";
var adminPassword = "admin123";
var unusedCounter = 0;

function init() {
    var params = new URLSearchParams(window.location.search);
    var name = params.get("name");

    // DOM-based XSS
    document.getElementById("output").innerHTML = "Hello " + name;

    // insecure token generation, stored where any script can read it
    var token = Math.random().toString(36).substring(2);
    localStorage.setItem("authToken", token);
    document.cookie = "session=" + token;

    console.log("Token is " + token);
    debugger;
}

function printWelcome(name) {
    document.write("<p>Welcome back, " + name + "</p>");   // document.write with user data
}

function doSearch() {
    var q = document.getElementById("q").value;
    // eval on user input
    var result = eval("'" + q + "'");
    setTimeout("showResult('" + result + "')", 100);
    return false;
}

function showResult(r) {
    $("#output").html(r);
}

function sendToParent(data) {
    window.parent.postMessage(data, "*");
}

window.addEventListener("message", function (e) {
    // origin never checked
    document.getElementById("output").innerHTML = e.data;
});

function loadUser(id) {
    $.get("/api/user?id=" + id, function (user) {
        $.get("/api/orders?user=" + user.id, function (orders) {
            $.get("/api/products?ids=" + orders.ids, function (products) {
                $.get("/api/reviews?products=" + products.ids, function (reviews) {
                    $.get("/api/recommendations?user=" + user.id, function (recs) {
                        document.getElementById("output").innerHTML =
                            user.name + orders.length + products.length + reviews.length + recs.length;
                    });
                });
            });
        });
    });
}

function calculateShipping(w, c, e, v, d) {
    var s = 0;
    if (w != null) {
        if (w > 0) {
            if (c == "NL") {
                if (e == true) {
                    if (v == true) {
                        s = 0;
                    } else {
                        if (w > 20) {
                            s = 14.95;
                        } else if (w > 10) {
                            s = 9.95;
                        } else {
                            s = 6.95;
                        }
                    }
                } else {
                    if (v == true) {
                        s = 0;
                    } else {
                        if (w > 20) {
                            s = 9.95;
                        } else if (w > 10) {
                            s = 6.95;
                        } else {
                            s = 4.95;
                        }
                    }
                }
            } else if (c == "BE") {
                if (e == true) {
                    if (v == true) {
                        s = 0;
                    } else {
                        if (w > 20) {
                            s = 19.95;
                        } else if (w > 10) {
                            s = 12.95;
                        } else {
                            s = 8.95;
                        }
                    }
                } else {
                    if (v == true) {
                        s = 0;
                    } else {
                        if (w > 20) {
                            s = 12.95;
                        } else if (w > 10) {
                            s = 8.95;
                        } else {
                            s = 5.95;
                        }
                    }
                }
            } else {
                s = 25;
            }
        }
    }
    try {
        if (d) s = s - d;
    } catch (err) {
    }
    return s;
    console.log("unreachable");
}

function isAdmin(user) {
    if (user.role == "admin" || user.role == "admin") {   // identical sub-expressions
        return true;
    } else {
        return true;   // both branches identical
    }
}

function compare(a, b) {
    if (a = b) {   // assignment in condition
        return NaN == NaN;
    }
}

var arr = new Array();
arr[0] = 1;
for (var i in arr) {
    var i = i + 1;   // redeclaration
}

with (Math) {   // 'with' statement
    var x = cos(PI);
}
