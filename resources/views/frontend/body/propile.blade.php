{{-- @php
    $id = Auth::user()->id;
    $profileData = App\Models\User::find($id);
@endphp --}}

<article id="propile">
    <h2 class="major">Propile</h2>
    <form method="post" enctype="multipart/form-data" action="#">
        <div class="fields">
            <div class="field row">
                {{-- <img class="wd-30 ht-30 rounded-circle" 
                src="{{ (!empty($profileData->image)) ? url('uploads/'.$profileData->image) : url('uploads/no_image.jpg') }}" 
                alt="profile"> --}}
                
            </div>
            <div class="field">
                <input type="file">
            </div>
            
            <div class="field half">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="" />
            </div>
            <div class="field half">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" value="" />
            </div>
            <div class="field half">
                <label for="email">Phone</label>
                <input type="text" name="phone" id="phone" value="" />
            </div>
            <div class="field half">
                <label for="address">Address</label>
                <input type="text" name="address" id="address" value="" />
            </div>
        </div>
        <ul class="actions">
            <li><input type="submit" value="Update" class="primary" /></li>
        </ul>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <input type="submit" value="Logout" class="btn btn-danger">
    </form>
</article>