@include('professional-layout.header')
@include('professional-layout.topbar')


<section class="contact-sec profile">
    <h2 class="grd-title">My Session Recordings</h2>

    <div class="overflow-x-auto mt-4">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User Name</th>
                    <th>User Email</th>
                    <th>Recording</th>
                    <th>Uploaded At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recordings as $recording)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $recording->user_name }}</td>
                    <td>{{ $recording->user_email }}</td>
                    <td>
                        <a href="{{ asset('/' . $recording->video_path) }}" target="_blank" class="text-blue">
                            View Recording
                        </a>
                    </td>
                    <td>{{ $recording->created_at->format('Y-m-d h:i A') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No recordings found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>


@include('professional-layout.footer')