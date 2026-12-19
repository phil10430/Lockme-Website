UPDATE user_details
SET profile_visibility = 'members_only'
WHERE profile_visibility = 'public'
   OR profile_visibility IS NULL;

ALTER TABLE user_details
    ALTER COLUMN profile_visibility SET DEFAULT 'members_only';
