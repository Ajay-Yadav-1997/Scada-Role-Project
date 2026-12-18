<!DOCTYPE html>
<html>

<head>
    <title>Create New User</title>
</head>

<body>
    <h3>Create New User</h3>
    @csrf
    <div class="form-page">
        <div class="formcontainer">
            <form method="POST" action="{{route('users.store')}}">
                <input type="text" name="name" placeholder="Enter Full name" value="{{old('name')}}">
                @error('name')
                    <p class="error">{{$message}}</p>
                @enderror
                <br>
                <input type="email" name="email" placeholder="Enter Email" value="{{old('email')}}">
                @error('email')
                    <p class="error">{{$message}}</p>
                @enderror
                <br>
                <input type="password" name="password" placeholder="Enter Password">
                @error('password')
                    <p class="error">{{$message}}</p>
                @enderror
                <br>
                
                <select name="role_id">
                    <option value="">Select Role</option>
                    @foreach ($roles as $role)
                        <option value="{{$role->id}}" 
                        {{old('role_id')==$role->id ? 'selected':''}}>{{$role->name}}</option>
                    @endforeach
                </select>

                @error('role_id')
                <p class="error">{{$message}}</p>
                @enderror

                <button type="submit">Create User</button>
            </form>
            
        </div>
    </div>
</body>

</html>