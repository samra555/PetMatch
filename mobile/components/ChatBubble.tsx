import { View, Text, StyleSheet } from 'react-native'

interface Message {
  id: string
  content: string
  is_own: boolean
  sent_at: string
}

interface ChatBubbleProps {
  message: Message
}

export default function ChatBubble({ message }: ChatBubbleProps) {
  return (
    <View style={[styles.row, message.is_own && styles.rowOwn]}>
      <View style={[styles.bubble, message.is_own ? styles.bubbleOwn : styles.bubbleOther]}>
        <Text style={[styles.text, message.is_own && styles.textOwn]}>{message.content}</Text>
        <Text style={[styles.time, message.is_own && styles.timeOwn]}>
          {new Date(message.sent_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
        </Text>
      </View>
    </View>
  )
}

const styles = StyleSheet.create({
  row:         { flexDirection: 'row', marginVertical: 2 },
  rowOwn:      { justifyContent: 'flex-end' },
  bubble:      { maxWidth: '75%', borderRadius: 18, paddingHorizontal: 14, paddingVertical: 8 },
  bubbleOther: { backgroundColor: '#f3f4f6', borderBottomLeftRadius: 4 },
  bubbleOwn:   { backgroundColor: '#F97316', borderBottomRightRadius: 4 },
  text:        { fontSize: 15, color: '#111827' },
  textOwn:     { color: '#fff' },
  time:        { fontSize: 11, color: '#9ca3af', marginTop: 2, textAlign: 'right' },
  timeOwn:     { color: 'rgba(255,255,255,0.7)' },
})

