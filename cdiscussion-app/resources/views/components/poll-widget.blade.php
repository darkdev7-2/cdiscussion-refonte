@if($poll)
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">Sondage</h3>
        </div>
        <div class="panel-body">
            <p style="font-weight: bold; margin-bottom: 15px;">{{ $poll->question }}</p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($hasVoted)
                <div class="poll-results">
                    @foreach($poll->options as $option)
                        @php
                            $totalVotes = $poll->options->sum('votes_count');
                            $percentage = $totalVotes > 0 ? round(($option->votes_count / $totalVotes) * 100) : 0;
                        @endphp
                        <div style="margin-bottom: 10px;">
                            <div class="clearfix">
                                <span class="pull-left">{{ $option->label }}</span>
                                <span class="pull-right">{{ $percentage }}%</span>
                            </div>
                            <div class="progress" style="height: 10px; margin-bottom: 5px;">
                                <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="{{ $percentage }}"
                                    aria-valuemin="0" aria-valuemax="100" style="width: {{ $percentage }}%;">
                                    <span class="sr-only">{{ $percentage }}% Complete</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="text-center text-muted" style="margin-top: 10px; font-size: 12px;">
                        Total votes: {{ $poll->options->sum('votes_count') }}
                    </div>
                </div>
            @else
                <form action="{{ route('polls.vote', $poll->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        @foreach($poll->options as $option)
                            <div class="radio">
                                <label>
                                    <input type="radio" name="poll_option_id" value="{{ $option->id }}" required>
                                    {{ $option->label }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-common btn-block btn-sm">Voter</button>
                </form>
            @endif
        </div>
    </div>
@endif