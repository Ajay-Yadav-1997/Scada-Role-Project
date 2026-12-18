<!DOCTYPE html>
<html>
    <body>
        <div class="container">
        <h1 id="table-heading">SCADA - Users Management</h1>
        <p id="user-count">Total users:{{$users->count()}}</p>
        <table>
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Name</td>
                    <td>Email</td>
                    <td>Role</td>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{$user->id}}</td>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{$user->role?->name??'no role assigned'}}</td>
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
    body{
        font-family: Arial, sans-serif;
        background-color: #f3f4f6;
        padding: 30px;
    }

    thead{
        background-color: grey;
        text-align: center;
    }

    .container{
        width: 100%;
        background-color: black;
        border-radius: 15px;
        padding: 10px;
    }

    table{
        width: 100%;
        margin: 0px;
    }
    #table-heading{
        color: white;
        flex-direction: row;
        display: flex;
        justify-content: left;
    }

      #user-count{
        color: white;
        flex-direction: row;
        display: flex;
        justify-content: right;
    }
   

    tbody{
        text-align: center;
        width: 100%;
    }

    tr,td{
        border-color: transparent;
        padding: 20px;
        color: white;
        border-bottom: solid 1px grey;
    }
</style>