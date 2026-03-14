import { Tabs } from 'expo-router'

export default function TabsLayout() {
  return (
    <Tabs screenOptions={{ tabBarActiveTintColor: '#F97316', headerShown: false }}>
      <Tabs.Screen name="discover"  options={{ title: 'Discover',  tabBarLabel: '🔥' }} />
      <Tabs.Screen name="matches"   options={{ title: 'Matches',   tabBarLabel: '💞' }} />
      <Tabs.Screen name="chat"      options={{ title: 'Chat',      tabBarLabel: '💬' }} />
      <Tabs.Screen name="profile"   options={{ title: 'Profile',   tabBarLabel: '👤' }} />
    </Tabs>
  )
}

