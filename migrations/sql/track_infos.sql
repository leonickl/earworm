create view track_infos as

with best as (
    select
        title,
        artist,
        track_id,
        album_id,
        deleted_at,
        row_number() over (
            partition by title, artist
            order by
                track_id is null,  -- rows with a track_id first
                album_id is null   -- then rows with an album_id first
        ) as rn
    from history
    where deleted_at is null
)
select case(title as text), case(artist as text), track_id, album_id, deleted_at
from best
where rn = 1;