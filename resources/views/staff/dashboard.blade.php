<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Staff Dashboard | StyleEra Thrift</title>


    <style>
        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;
            padding: 24px;
            background: #f6f7f3;
            color: #24352b;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }


        .container {
            max-width: 1000px;
            margin: 20px auto;
        }


        .navigation {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }


        .navigation form {
            margin: 0;
        }


        .button {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid #365f7d;
            border-radius: 9px;
            background: #365f7d;
            color: white;
            font: inherit;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }


        .button:hover {
            background: #294b65;
        }


        .button:focus-visible {
            outline: 3px solid #4a7fa7;
            outline-offset: 3px;
        }


        .logout {
            background: white;
            border-color: #b42318;
            color: #b42318;
        }


        .logout:hover {
            background: #fef3f2;
        }


        .welcome {
            margin-top: 24px;
            padding: 24px;
            border: 1px solid #dce4eb;
            border-top: 4px solid #4a7fa7;
            border-radius: 14px;
            background: white;
        }


        h1 {
            margin: 0 0 8px;
            color: #365f7d;
        }


        .welcome p {
            margin: 6px 0;
        }


        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 24px;
        }


        .card {
            padding: 24px;
            border: 1px solid #dce4eb;
            border-radius: 14px;
            background: white;
        }


        .card h2 {
            margin-top: 0;
            color: #365f7d;
            font-size: 20px;
        }


        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            background: #e8f0f7;
            color: #365f7d;
            font-size: 13px;
        }


        @media (max-width: 600px) {
            body {
                padding: 16px;
            }


            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>


<body>
    <main class="container">
        <nav class="navigation" aria-label="Account navigation">
            <a href="{{ route('home') }}" class="button">
                Browse Store
            </a>


            <a href="{{ route('profile.edit') }}" class="button">
                My Profile
            </a>


            <a href="{{ route('staff.inventory.index') }}" class="button">
                Inventory
            </a>


            @can('access-admin')
                <a href="{{ route('admin.dashboard') }}" class="button">
                    Admin Dashboard
                </a>
            @endcan


            <form action="{{ route('logout') }}" method="POST">
                @csrf


                <button type="submit" class="button logout">
                    Logout
                </button>
            </form>
        </nav>


        <section class="welcome">
            <h1>Staff Dashboard</h1>


            <p>Welcome, {{ auth()->user()->name }}.</p>


            <p>
                This area is for answering customer questions
                and processing customer orders.
            </p>
        </section>


        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif
        
        <div class="cards">
            <section class="card">
                <h2>Customer Questions</h2>


                <p>
                    View customer questions and write public shop replies.
                </p>
                    
                <a href="{{ route('staff.questions.index') }}" class="button">Open Customer Questions</a>

                <span class="status">Access will be connected next</span>
            </section>


            <section class="card">
                <h2>Customer Orders</h2>


                <p>
                    Review customer orders and confirm pending orders.
                </p>


                <a href="{{ route('staff.orders.index') }}" class="button">Open Customer Orders</a>


            </section>

            <section class="card">
                <h2>Inventory</h2>


                <p>
                    View and update product stock quantities.
                </p>


                <a href="{{ route('staff.inventory.index') }}" class="button">Open Inventory</a>


            </section>
        </div>
    </main>
</body>
</html>