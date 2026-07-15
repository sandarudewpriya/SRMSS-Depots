@props(['user'])
<div class="user-item card">
    <a href="#">
        <img
            src="{{asset('/img/profilePic.jpg')}}"
            alt=""
            class="user-item-img rounded-t"
        />
    </a>
    <div class="p-medium">
        <div class="flex items-center justify-between">
            <small class="m-0 text-muted">{{$user->Name}}</small>
        </div>
        <h2 class="user-item-title">{{$user->Category}}</h2>
        <p class="m-0">
            <span class="user-item-badge">{{$user->depotUser->Name}}</span>
            <span class="user-item-badge m-440">{{$user->Mobile_Number}}</span>
        </p>
        <div>
            <a
                href="{{route('admin.edit',$user->id)}}"
                class="btn btn-edit inline-flex items-center"
                style="display: inline-block"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                    style="width: 12px; margin-right: 5px"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"
                    />
                </svg>

                edit
            </a>
            <form action="{{route('admin.delete',$user->id)}}"
                  method="POST" class="inline-flex" style="display: inline-block">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Are you sure you want to delete this user: {{$user->Name}}?')"
                        class="btn btn-delete inline-flex items-center">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 12px; margin-right: 5px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                        />
                    </svg>

                    delete
                </button>
            </form>
        </div>
    </div>
</div>
