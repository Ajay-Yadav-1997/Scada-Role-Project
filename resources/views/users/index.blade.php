<!DOCTYPE html>
<html>

<body>

    <div id="scadacontainer">
        <div>
            <img src="https://visionworldtech.com/wp-content/uploads/2024/08/vision-logo-262x300.png.webp" alt=""
                height="50px" width="50px">
        </div>

        <div id="seperator"></div>

        <div>
            <p id="bigtext">SCADA</p>
            <p id="smalltext">Users Management</p>
        </div>

        <div class="header-rightcontainer">
            <!-- <img src="" alt="" height="25px" width="25px">
              -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#ffffff">
                <path
                    d="M1,20V17.2q0-.85.44-1.56.44-.71 1.16-1.09 1.55-.78 3.15-1.16T9,13t3.25,.39t3.15,1.16q.72,.38 1.16,1.09T17,17.2V20H1Zm18,0V17q0-1.1-.61-2.11-.61-1.01-1.74-1.74 1.27,.15 2.4,.51 1.13,.36 2.1,.89.9,.5 1.38,1.11T23,17v3H19ZM6.18,10.83Q5,9.65 5,8t1.18-2.82T9,4t2.83,1.18T13,8t-1.17,2.82T9,12t-2.82-1.17Zm11.65,0Q16.65,12 15,12q-.27,0-.7-.06t-.7-.14q.67-.8 1.04-1.78T15,8t-.36-2.03T13.6,4.2q.35-.13.7-.16T15,4q1.65,0 2.82,1.18T19,8t-1.18,2.82ZM3,18H15V17.2q0-.27-.14-.5-.14-.22-.36-.35-1.35-.68-2.72-1.01T9,15t-2.77,.34-2.73,1.01q-.22,.13-.36,.35T3,17.2V18Z" />
            </svg>
            <p>Total Users:</p>
            <div id="number">{{$users->count()}}</div>
        </div>

        <div class="logoutcontainer">
            <form action="{{route('logout')}}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                         Logout
                </button>
            </form>
        </div>

    </div>

    <div class="header-rightcontainer1">
        <div class="addusercontainer">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#ffffff">
                <path
                    d="M1,20V17.2q0-.85.44-1.56.44-.71 1.16-1.09 1.55-.78 3.15-1.16T9,13t3.25,.39t3.15,1.16q.72,.38 1.16,1.09T17,17.2V20H1Zm18,0V17q0-1.1-.61-2.11-.61-1.01-1.74-1.74 1.27,.15 2.4,.51 1.13,.36 2.1,.89.9,.5 1.38,1.11T23,17v3H19ZM6.18,10.83Q5,9.65 5,8t1.18-2.82T9,4t2.83,1.18T13,8t-1.17,2.82T9,12t-2.82-1.17Zm11.65,0Q16.65,12 15,12q-.27,0-.7-.06t-.7-.14q.67-.8 1.04-1.78T15,8t-.36-2.03T13.6,4.2q.35-.13.7-.16T15,4q1.65,0 2.82,1.18T19,8t-1.18,2.82ZM3,18H15V17.2q0-.27-.14-.5-.14-.22-.36-.35-1.35-.68-2.72-1.01T9,15t-2.77,.34-2.73,1.01q-.22,.13-.36,.35T3,17.2V18Z" />
            </svg>

            <a href="{{route('users.create')}}">
                <p id="addusertext">Add Users</p>
            </a>

        </div>
    </div>

    <div class="container">
        <table>
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Name</td>
                    <td>Email</td>
                    <td>Role</td>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{$user->id}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->role?->name ?? 'no role assigned'}}</td>
                        <td>
                            <img src="{{ asset('images/delete.png')}}" alt="delete" width="25" height="25"
                                style="object-fit: contain;">

                            <a href="{{route('users.edit',$user->id)}}">
                                <img src="{{ asset('images/edit.png') }}" alt="edit" width="25" height="25"
                                style="object-fit: contain;">
                            </a>

                            
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="empty">
                            User Data Not Found
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

</body>

</html>

<style>
    .logoutcontainer{
        flex-direction: row;
        display: flex;
        justify-content: center;
        align-items: center;
        marker-start: 10px;
    }

    .logout-button{
        background-color: blue;
        color: white;
        border-radius: 10px;
        border-color: transparent;
        padding: 20px;
    }
    .addusercontainer {
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: blue;
        border-radius: 10px;
        margin-top: 30px;
        margin-bottom: 30px;
        padding-left: 5px;
        padding-right: 5px;
        color: white;
        gap: 10px;
    }

    .header-rightcontainer {
        display: flex;
        gap: 10px;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        float: right;
        margin-left: auto;

    }

    .header-rightcontainer1 {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        float: right;
        margin-left: auto;
    }

    #number {
        text-align: center;
        background-color: blue;
        padding: 10px;
        font-size: 30px;
        margin: 2px;
        border-radius: 3px;
    }

    #bigtext {
        font-size: 20px;
    }

    #smalltext {}

    img {
        margin-right: 10px;
        border-radius: 10px;
        margin-top: 15px;
    }

    #scadacontainer {
        display: flex;
        color: white;
        padding-left: 20px;
        padding-right: 20px;
        padding-top: 5px;
        padding-bottom: 5px;
        border-radius: 10px;
        background-color: #002969;
    }

    #seperator {
        width: 2px;
        height: 100px;
        color: solid #cde1fd 2px;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #cde1fd;
        padding: 30px;
    }

    thead {
        background-color: grey;
        text-align: center;
    }

    .container {
        width: 100%;
        background-color: black;
        border-radius: 15px;
        padding: 10px;
    }

    table {
        width: 100%;
        margin: 0px;
    }

    #table-heading {
        color: white;
        flex-direction: row;
        display: flex;
        justify-content: left;
    }

    #user-count {
        color: white;
        flex-direction: row;
        display: flex;
        justify-content: right;
    }


    tbody {
        text-align: center;
        width: 100%;
    }

    tr,
    td {
        border-color: transparent;
        padding: 20px;
        color: white;
        border-bottom: solid 1px grey;
    }

    a {
        text-decoration: none;
        color: white;
    }
</style>