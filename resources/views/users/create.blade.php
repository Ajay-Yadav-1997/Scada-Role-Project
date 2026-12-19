<!DOCTYPE html>
<html>

<head>
    <title>Create New User</title>
</head>

<body>
    
    <div class="form-page">

        
        <div class="formcontainer">

            <h3>Create New User</h3>

            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <!-- User Name -->
                <input
                    type="text"
                    name="name"
                    placeholder="Enter Full Name"
                    value="{{ old('name') }}"
                >
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
                <br>

                <!-- Email -->
                <input
                    type="email"
                    name="email"
                    placeholder="Enter Email"
                    value="{{ old('email') }}"
                >
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
                <br>

                <!-- Password -->
                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                >
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
                <br>

                <!-- Confirm Password -->
                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm Password"
                >
                @error('password_confirmation')
                    <p class="error">{{ $message }}</p>
                @enderror
                <br>

                <!-- Select Role -->
                <select name="role_id">
                    <option value="">Select Role</option>

                    @foreach ($roles as $role)
                        <option
                            value="{{ $role->id }}"
                            {{ old('role_id') == $role->id ? 'selected' : '' }}
                        >
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>

                @error('role_id')
                    <p class="error">{{ $message }}</p>
                @enderror

                <br>

                <button type="submit">Create User</button>

            </form>

           <div class="goback">
             <a href="{{ route('users.index') }}">Go Back</a>
           </div>

        </div>
    </div>

</body>
</html>

<style>
    .form-page{
        height: 100vh;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .formcontainer{
       padding-top: 40px;
       padding-bottom: 40px;
       padding-left: 80px;
       padding-right: 80px;
        border-radius: 20px;
       background-color: #A7D160;
    }


    input,select,button{
        margin-top: 10px;
        border-radius: 10px;
        padding: 10px;
        border-color: transparent;
    }

     button{
        margin-top: 10px;
        border-radius: 10px;
        padding: 10px;
        background-color: blue;
        color: white;
    }
    select,button{
        width: 100%;
        padding-left: 20px;
        padding-right: 40px;
    }
    a{
        margin-top: 10px;
        color: red;
        text-align: center;
    }

    .goback,h3{
        align-items: center;
        display: flex;
        flex-direction: row;
        margin-top: 10px;
        justify-content: center;
    }
    

</style>