-- Add status column to feedback table
ALTER TABLE feedback 
ADD COLUMN IF NOT EXISTS status VARCHAR(10) DEFAULT 'pending' NOT NULL;

-- Update existing records to have default status if needed
UPDATE feedback SET status = 'pending' WHERE status IS NULL;

-- Add indexes for better performance
ALTER TABLE feedback
ADD INDEX idx_status (status),
ADD INDEX idx_created_at (created_at);
