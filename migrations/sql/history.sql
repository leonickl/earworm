create view history (
    source, id, time, duration, title, artist,
    track_id, album_id,
    created_at, modified_at, deleted_at
) as
select * from (
    -- navidrome history as it is
    select 'navidrome' as source, id,
        time, duration, title, artist,
        null as track_id, null as album_id,
        created_at, modified_at, deleted_at
    from history_navidrome

    union

    -- wavio history as it is
    select 'wavio' as source, id,
        time, duration, title, artist,
        null as track_id, null as album_id,
        created_at, modified_at, deleted_at
    from history_wavio

    union

    -- extended spotify history considering aliases
    select 'spotify_extended' as source, hist.id,
        hist.time, hist.duration,
        coalesce(ali.local_title, hist.title) as title,
        coalesce(ali.local_artist, hist.artist) as artist,
        hist.track_id as track_id, hist.album_id as album_id,
        hist.created_at, hist.modified_at, hist.deleted_at
    from history_spotify_extended as hist
    left join spotify_aliases as ali
    on hist.title = ali.spotify_title and hist.artist = ali.spotify_artist

    union

    -- spotify api history considering aliases and skip
    -- those already in extended history table
    select 'spotify' as source, hist.id,
        hist.time, hist.duration,
        coalesce(ali.local_title, hist.title) as title,
        coalesce(ali.local_artist, hist.artist) as artist,
        hist.track_id as track_id, hist.album_id as album_id,
        hist.created_at, hist.modified_at, hist.deleted_at
    from (
        select * from history_spotify where time not in (
            select time from history_spotify_extended
        )
    ) as hist
    left join spotify_aliases as ali
    on hist.title = ali.spotify_title and hist.artist = ali.spotify_artist
) as sub
where artist not in (select artist from blacklist_artists where deleted_at is null);