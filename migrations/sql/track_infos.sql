create view track_infos as

select * from (
    select distinct title, artist, track_id, album_id, deleted_at
        from history_spotify_extended

    union

    select distinct title, artist, track_id, album_id, deleted_at
        from history_spotify
)
where deleted_at is null and coalesce(track_id, album_id) is not null;