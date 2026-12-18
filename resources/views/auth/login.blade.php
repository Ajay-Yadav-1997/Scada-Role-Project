<!DOCTYPE html>
<html>

<head>
    <title style="text-align: center;">Scada Login</title>
</head>

<body>
    <div class="page-cotainer">
        <div class="formcontainer">
            <h5>SCADA Login</h5>
            <form method="POST" action="{{route('login')}}">
                @csrf
                <div>
                    <!-- <label for="email">Email:</label> -->
                    <input type="email" name="email" value="{{old('email')}}">
                    @error('email')
                        <p id="invalidemailpassword">{{$message}}</p>
                    @enderror
                </div>

                <div>
                    <!-- <label for="password">Password:</label> -->
                    <input type="password" name="password">
                    @error('password')
                        <p id="invalidemailpassword">{{$message}}</p>
                    @enderror
                </div>

                <button type="submit">Login</button>

            </form>
        </div>
    </div>
</body>

</html>

<style>
    .page-cotainer {
        display: flex;
        height: 100vh;
        justify-content: center;
        align-items: center;
    }
    h5{
        text-align: center;
        color: white;
    }

    .formcontainer {
        align-items: center;
        padding-top: 40px;
        padding-bottom: 40px;
        padding-left: 40px;
        padding-right: 40px;
        padding-bottom: 40px;
        border-radius: 10px;
        background-color: #777799;
    }
    input{
        padding: 6px;
        margin-top: 10px;
        border-radius: 5px;
        border-color: transparent;
    
    }

    button{
        margin-top: 10px;
        width: 100%;
        padding: 5px;
        background-color: royalblue;
        border-color: navy;
        border-radius: 10px;
        color: white;
    }

    #invalidemailpassword{
        color: red;
    }

</style>